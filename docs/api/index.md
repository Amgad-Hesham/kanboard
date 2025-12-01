# Kanboard API Documentation

This directory contains comprehensive documentation for the Kanboard JSON-RPC API.

## Table of Contents

### Getting Started
- [API Authentication](authentication.md) - Authentication methods and configuration
- [API Examples](examples.md) - Code examples in cURL, Python, Ruby, and Java

### Core API Procedures
- [Application API Procedures](application_procedures.md) - Application-level operations
- [Automatic Actions API Procedures](action_procedures.md) - Automated action management

### Project Management
- [Project API Procedures](project_procedures.md) - Project CRUD operations
- [Project File API Procedures](project_file_procedures.md) - Project file management
- [Project Metadata API Procedures](project_metadata_procedures.md) - Project metadata operations
- [Project Permission API Procedures](project_permission_procedures.md) - Project access control

### Board & Columns
- [Board API Procedures](board_procedures.md) - Board display and structure
- [Column API Procedures](column_procedures.md) - Column management
- [Swimlane API Procedures](swimlane_procedures.md) - Swimlane operations

### Task Management
- [Task API Procedures](task_procedures.md) - Task CRUD and operations
- [Task File API Procedures](task_file_procedures.md) - Task file attachments
- [Task Metadata API Procedures](task_metadata_procedures.md) - Task metadata operations
- [Subtask API Procedures](subtask_procedures.md) - Subtask management
- [Subtask Time Tracking API Procedures](subtask_time_tracking_procedures.md) - Time tracking for subtasks

### Task Organization
- [Category API Procedures](category_procedures.md) - Category management
- [Tags API Procedures](tags_procedures.md) - Tag operations
- [Comment API Procedures](comment_procedures.md) - Task comments

### Task Links
- [Internal Task Link API Procedures](internal_task_link_procedures.md) - Links between tasks
- [External Task Link API Procedures](external_task_link_procedures.md) - External integrations
- [Link API Procedures](link_procedures.md) - Link label management

### User & Group Management
- [User API Procedures](user_procedures.md) - User management
- [Current User API Procedures](me_procedures.md) - Logged-in user operations
- [Group API Procedures](group_procedures.md) - Group management
- [Group Member API Procedures](group_member_procedures.md) - Group membership

## API Endpoint

All API calls are made to: `https://YOUR_SERVER/jsonrpc.php`

## Authentication

The API supports HTTP Basic Authentication and custom header authentication. See [API Authentication](authentication.md) for details.

## Request Format

All requests use JSON-RPC 2.0 format:

```json
{
  "jsonrpc": "2.0",
  "method": "methodName",
  "id": 1234567890,
  "params": {
    "param1": "value1",
    "param2": "value2"
  }
}
```

## Response Format

Successful responses:

```json
{
  "jsonrpc": "2.0",
  "id": 1234567890,
  "result": { ... }
}
```

Error responses:

```json
{
  "jsonrpc": "2.0",
  "id": 1234567890,
  "error": {
    "code": -32601,
    "message": "Method not found"
  }
}
```

## Additional Resources

- [Official Kanboard Documentation](https://docs.kanboard.org/)
- [Python API Client](https://github.com/kanboard/python-api-client)
- [Kanboard GitHub Repository](https://github.com/kanboard/kanboard)
