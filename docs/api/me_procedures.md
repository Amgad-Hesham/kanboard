# Current User API Procedures

## getMe
- Purpose: Get logged user information
- Parameters: none
- Result on success: user properties
- Result on failure: false

## getMyDashboard
- Purpose: Get dashboard information for the logged user
- Parameters: none
- Result on success: dashboard properties
- Result on failure: false

## getMyActivityStream
- Purpose: Get activity stream for the logged user
- Parameters: none
- Result on success: list of events
- Result on failure: false

## createMyPrivateProject
- Purpose: Create a private project for the logged user
- Parameters:
  - name (string, required)
  - description (string, optional)
- Result on success: project_id
- Result on failure: false

## getMyProjectsList
- Purpose: Get projects list for the logged user
- Parameters: none
- Result on success: dictionary of project_id => project_name
- Result on failure: false

## getMyOverdueTasks
- Purpose: Get overdue tasks for the logged user
- Parameters: none
- Result on success: list of tasks
- Result on failure: false

## getMyProjects
- Purpose: Get projects for the logged user
- Parameters: none
- Result on success: list of projects
- Result on failure: false
