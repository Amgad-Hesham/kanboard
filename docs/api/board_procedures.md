# Board API Procedures

## getBoard
- Purpose: Get all necessary information to display a board
- Parameters:
  - project_id (integer, required)
- Result on success: board properties
- Result on failure: empty list

Request example:

```json
{ "jsonrpc": "2.0", "method": "getBoard", "id": 827046470, "params": [ 1 ] }
```

Response example: (truncated for brevity - returns complete board structure with columns, tasks, and swimlanes)

```json
{
  "jsonrpc": "2.0",
  "id": 827046470,
  "result": [
    {
      "id": 0,
      "name": "Default swimlane",
      "columns": [
        {
          "id": "1",
          "title": "Backlog",
          "position": "1",
          "project_id": "1",
          "task_limit": "0",
          "description": "",
          "tasks": [],
          "nb_tasks": 0,
          "score": 0
        }
      ],
      "nb_columns": 4,
      "nb_tasks": 2
    }
  ]
}
```
