# Category API Procedures

## createCategory
- Purpose: Create a new category
- Parameters:
  - project_id (integer, required)
  - name (string, required)
- Result on success: category_id
- Result on failure: false

## getCategory
- Purpose: Get category information
- Parameters:
  - category_id (integer, required)
- Result on success: category properties
- Result on failure: false

## getAllCategories
- Purpose: Get all categories for a project
- Parameters:
  - project_id (integer, required)
- Result on success: list of categories
- Result on failure: false

## updateCategory
- Purpose: Update a category
- Parameters:
  - category_id (integer, required)
  - name (string, required)
- Result on success: true
- Result on failure: false

## removeCategory
- Purpose: Remove a category
- Parameters:
  - category_id (integer, required)
- Result on success: true
- Result on failure: false
