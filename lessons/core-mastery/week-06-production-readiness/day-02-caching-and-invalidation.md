# Day 2 — Caching and Invalidation

**Time** — 60–90 minutes  
**Practice app** — `workspace-manager`  
**Outcome** — Cache task counts for each workspace and verify that a task status change refreshes only the affected workspace’s totals.

## 1. Choose the data and key

Cache task counts by status. All members of a workspace see the same counts, so the cache key needs the workspace ID. Keep the dashboard route inside the authenticated workspace group so membership is checked before serving cached data.

During local practice, use a persistent cache store such as `file` so successive HTTP requests share cache entries. Use a five-minute expiration for this exercise. The expiration limits how long a missed invalidation can leave data stale.

## 2. Cache the query

When implementing, create a `WorkspaceTaskStats` service in `app/Services/` and import `App\Models\Workspace` and `Illuminate\Support\Facades\Cache`.

```php
public function forWorkspace(Workspace $workspace): array
{
    return Cache::remember($this->key($workspace), now()->addMinutes(5), function () use ($workspace): array {
        return $workspace->tasks()
            ->selectRaw('tasks.status, COUNT(*) as total')
            ->groupBy('tasks.status')
            ->pluck('total', 'tasks.status')
            ->map(fn ($total): int => (int) $total)
            ->all();
    });
}

public function forget(Workspace $workspace): void
{
    Cache::forget($this->key($workspace));
}

private function key(Workspace $workspace): string
{
    return 'workspace:'.$workspace->getKey().':task-status-counts';
}
```

Inject the service into the dashboard controller. Add a `GET /dashboard` route inside Week 4’s workspace group and return the counts for its bound workspace. A missing status group has a count of zero. The counts query selects only a status and its aggregate, so the cached value contains plain data.

## 3. Invalidate after the write commits

Implement or reuse a scoped task status update action. Require membership and the task policy’s status-update ability, and validate the selected status against the app’s allowed values. After saving the new status, clear the affected workspace’s stats. If the save runs inside a transaction, register the invalidation with `DB::afterCommit()` inside that transaction.

```php
DB::afterCommit(fn () => $stats->forget($workspace));
```

Apply the same invalidation wherever the feature changes these counts, including task creation, task deletion, and existing project deletion that cascades to tasks. If a later feature moves a project across workspaces, clear both workspaces. A change to a task’s assignee alone leaves these counts unchanged.

The file-based cache works with explicit keys and `forget()`. Cache tags can group related keys on stores that support them, such as Redis. This exercise needs only one stats key per workspace.

## 4. Verify two workspaces

Use two workspaces with different task counts and an account that belongs to both. Inspect SQL with a local query logger and look specifically for the task aggregate query, since authentication and membership may run queries of their own.

| Action | Expected result |
| --- | --- |
| Open Workspace A’s dashboard twice within five minutes. | The first request runs the aggregate query. The second serves the same counts from cache. |
| Open Workspace B’s dashboard. | It shows its own counts using a separate key. |
| Change a Pending task to Completed in Workspace A. | The next A request recomputes the aggregate and reflects the new status. B keeps its cached result. |
| Submit an invalid status. | Validation rejects the write. The saved task and stats stay the same. |

## 5. Recall

1. Why does the cache key include the workspace ID?
2. Why should invalidation wait until the transaction commits?
3. Why is project deletion on the invalidation list when the cache counts tasks?

[Laravel cache](https://laravel.com/docs/13.x/cache)

**Next** — Day 3, Feature Tests, Unit Tests, and Fakes.
