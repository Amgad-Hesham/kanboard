This repository is the development code version of kanboard

# Kanboard Coding Standards

Source: https://docs.kanboard.org/v1/dev/coding_standards/

## PHP Code
- Indentation: 4 spaces
- Line return: Unix (\n)
- Encoding: UTF-8
- Use only the opening tags `<?php` or `<?=` for templates; never use `<?`.
- Always write PHPDoc comments for methods and class properties.
- Coding style: [PSR-1](http://www.php-fig.org/psr/psr-1/) and [PSR-2](http://www.php-fig.org/psr/psr-2/).

## JavaScript Code
- Indentation: 4 spaces
- Line return: Unix (\n)

## CSS Code
- Indentation: 4 spaces
- Line return: Unix (\n)



# Kanboard Developer & Architecture Index
Note: there are md files for these links at [Plugin Docs](../docs/plugins) docs/plugins
## Developer Guide
Source: https://docs.kanboard.org/v1/dev/

- [Automated Tests](https://docs.kanboard.org/v1/dev/tests/)
- [Building JavaScript and CSS Files](https://docs.kanboard.org/v1/dev/assets/)
- [Coding Standards](https://docs.kanboard.org/v1/dev/coding_standards/)
- [Translations](https://docs.kanboard.org/v1/dev/translations/)
- [Webhooks](https://docs.kanboard.org/v1/dev/webhooks/)

## Plugin & Architecture Guide
Source: https://docs.kanboard.org/v1/plugins/

### Core Architecture
- [Authentication Architecture](https://docs.kanboard.org/v1/plugins/authentication_architecture/)
- [Authorization Architecture](https://docs.kanboard.org/v1/plugins/authorization/)
- [Plugin Hooks](https://docs.kanboard.org/v1/plugins/hooks/)
- [Using Events](https://docs.kanboard.org/v1/plugins/events/)
- [Custom Routes](https://docs.kanboard.org/v1/plugins/routes/)
- [Plugin Schema Migrations](https://docs.kanboard.org/v1/plugins/schema_migrations/)

### Providers & Extensions
- [Authentication Providers](https://docs.kanboard.org/v1/plugins/authentication_providers/)
- [Avatar Providers](https://docs.kanboard.org/v1/plugins/avatar/)
- [Custom Group Providers](https://docs.kanboard.org/v1/plugins/group_providers/)
- [External Link Providers](https://docs.kanboard.org/v1/plugins/external_links/)
- [External Task Providers](https://docs.kanboard.org/v1/plugins/external_tasks/)
- [Mail Transport](https://docs.kanboard.org/v1/plugins/mail_transports/)

### Other
- [Add Notification Types](https://docs.kanboard.org/v1/plugins/notifications/)
- [Adding Automatic Actions](https://docs.kanboard.org/v1/plugins/automatic_actions/)
- [LDAP Library](https://docs.kanboard.org/v1/plugins/ldap_client/)
- [Metadata](https://docs.kanboard.org/v1/plugins/metadata/)
- [Plugin Overrides](https://docs.kanboard.org/v1/plugins/overrides/)
- [Plugin Registration](https://docs.kanboard.org/v1/plugins/registration/)
- [Registering New Helpers](https://docs.kanboard.org/v1/plugins/helpers/)


**Most importantly how to create new apis**
# Kanboard Plugin Hooks

Source: https://docs.kanboard.org/v1/plugins/hooks/

## Add New API Methods
Kanboard uses [JSON-RPC](https://github.com/kanboard/kanboard/tree/main/libs/jsonrpc) to handle API calls.
To add a new method:
```php
$this->api->getProcedureHandler()->withCallback('my_method', function() { return 'foobar'; });
```

## Add New Console Commands
Kanboard uses [Symfony Console](http://symfony.com/doc/current/components/console/introduction.html).
```php
$this->cli->add(new MyCommand());
```

## Add New Task Filters
Extend the `taskLexer` container:
```php
public function initialize() {
    $this->container->extend('taskLexer', function($taskLexer, $c) {
        $taskLexer->withFilter(TaskBoardDateFilter::getInstance($c)->setDateParser($c['dateParser']));
        return $taskLexer;
    });
}
```

## Application Hooks
Hooks can extend, replace, filter data, or change default behavior.
Example: `controller:calendar:user:events`

### Listen to Hook Events
```php
$this->hook->on('hook_name', $callable);
```

### Hooks Executed Only Once
Example: `model:subtask-time-tracking:calculate:time-spent`

## Template Hooks
Attach new content to existing templates.
```php
$this->template->hook->attach('template:dashboard:sidebar', 'myplugin:dashboard/sidebar');
```

### Common Template Hooks
- `template:layout:head`
- `template:layout:top`
- `template:layout:bottom`
- `template:dashboard:sidebar`
- `template:project:sidebar`
- `template:board:task:footer`
- (See source for full list)



# Kanboard API Reference Index

Source: https://docs.kanboard.org/v1/api/

## Introduction
There are two types of API access: (details to be fetched if needed)

## API Procedures
- [API Authentication](https://docs.kanboard.org/v1/api/authentication/)
- [API Examples](https://docs.kanboard.org/v1/api/examples/)
- [Application API Procedures](https://docs.kanboard.org/v1/api/application_procedures/)
- [Automatic Actions API Procedures](https://docs.kanboard.org/v1/api/action_procedures/)
- [Board API Procedures](https://docs.kanboard.org/v1/api/board_procedures/)
- [Category API Procedures](https://docs.kanboard.org/v1/api/category_procedures/)
- [Column API Procedures](https://docs.kanboard.org/v1/api/column_procedures/)
- [Comment API Procedures](https://docs.kanboard.org/v1/api/comment_procedures/)
- [Current User API Procedures](https://docs.kanboard.org/v1/api/me_procedures/)
- [External Task Link API Procedures](https://docs.kanboard.org/v1/api/external_task_link_procedures/)
- [Group API Procedures](https://docs.kanboard.org/v1/api/group_procedures/)
- [Group Member API Procedures](https://docs.kanboard.org/v1/api/group_member_procedures/)
- [Internal Task Link API Procedures](https://docs.kanboard.org/v1/api/internal_task_link_procedures/)
- [Link API Procedures](https://docs.kanboard.org/v1/api/link_procedures/)
- [Project API Procedures](https://docs.kanboard.org/v1/api/project_procedures/)
- [Project File API Procedures](https://docs.kanboard.org/v1/api/project_file_procedures/)
- [Project Metadata API Procedures](https://docs.kanboard.org/v1/api/project_metadata_procedures/)
- [Project Permission API Procedures](https://docs.kanboard.org/v1/api/project_permission_procedures/)
- [Subtask API Procedures](https://docs.kanboard.org/v1/api/subtask_procedures/)
- [Subtask Time Tracking API Procedures](https://docs.kanboard.org/v1/api/subtask_time_tracking_procedures/)
- [Swimlane API Procedures](https://docs.kanboard.org/v1/api/swimlane_procedures/)
- [Tags API Procedures](https://docs.kanboard.org/v1/api/tags_procedures/)
- [Task API Procedures](https://docs.kanboard.org/v1/api/task_procedures/)
- [Task File API Procedures](https://docs.kanboard.org/v1/api/task_file_procedures/)
- [Task Metadata API Procedures](https://docs.kanboard.org/v1/api/task_metadata_procedures/)
- [User API Procedures](https://docs.kanboard.org/v1/api/user_procedures/)



