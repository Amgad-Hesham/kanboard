# External Task Link API Procedures

## getExternalTaskLinkTypes
- Purpose: Get all external link types
- Parameters: none
- Result on success: list of link types
- Result on failure: false

## getExternalTaskLinkProviderDependencies
- Purpose: Get dependencies for external link providers
- Parameters:
  - provider_name (string, required)
- Result on success: list of dependencies
- Result on failure: false

## createExternalTaskLink
- Purpose: Create an external link
- Parameters:
  - task_id (integer, required)
  - url (string, required)
  - dependency (string, required)
- Result on success: link_id
- Result on failure: false

## updateExternalTaskLink
- Purpose: Update an external link
- Parameters:
  - link_id (integer, required)
  - url (string, required)
  - dependency (string, required)
- Result on success: true
- Result on failure: false

## getExternalTaskLinkById
- Purpose: Get an external link by ID
- Parameters:
  - link_id (integer, required)
- Result on success: link properties
- Result on failure: false

## getAllExternalTaskLinks
- Purpose: Get all external links for a task
- Parameters:
  - task_id (integer, required)
- Result on success: list of links
- Result on failure: false

## removeExternalTaskLink
- Purpose: Remove an external link
- Parameters:
  - link_id (integer, required)
- Result on success: true
- Result on failure: false
