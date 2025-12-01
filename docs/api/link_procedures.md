# Link API Procedures

## getAllLinks
- Purpose: Get the list of all link labels
- Parameters: none
- Result on success: list of links
- Result on failure: false

## getOppositeLinkId
- Purpose: Get the opposite link ID
- Parameters:
  - link_id (integer, required)
- Result on success: link_id
- Result on failure: false

## getLinkByLabel
- Purpose: Get a link by label
- Parameters:
  - label (string, required)
- Result on success: link properties
- Result on failure: false

## getLinkById
- Purpose: Get a link by ID
- Parameters:
  - link_id (integer, required)
- Result on success: link properties
- Result on failure: false

## createLink
- Purpose: Create a new link label
- Parameters:
  - label (string, required)
  - opposite_label (string, optional)
- Result on success: link_id
- Result on failure: false

## updateLink
- Purpose: Update a link
- Parameters:
  - link_id (integer, required)
  - label (string, required)
  - opposite_label (string, optional)
- Result on success: true
- Result on failure: false

## removeLink
- Purpose: Remove a link
- Parameters:
  - link_id (integer, required)
- Result on success: true
- Result on failure: false
