# Plugin Hooks

## Add New API Methods
Kanboard uses the library [JSON-RPC](https://github.com/kanboard/kanboard/tree/main/libs/jsonrpc) to handle API calls.
To add a new method, you can do something like this in your plugin:

```php
$this->api->getProcedureHandler()->withCallback('my_method', function() {
    return 'foobar';
});
```

`$this->container['api']` or `$this->api` exposes an instance of the object `JsonRPC\Server`.

## Add New Console Commands
Kanboard uses the library [Symfony Console](http://symfony.com/doc/current/components/console/introduction.html) to handle local command-line operations.
Kanboard exposes an instance of the object `Symfony\Component\Console\Application` via `$this->cli`. You can add new commands in your plugin:

```php
$this->cli->add(new MyCommand());
```

## Add New Task Filters
Since the task lexer is a factory that returns a new instance each time, you must extend the `taskLexer` container using the `extend()` method of Pimple.

Here is an example:

```php
public function initialize()
{
    $this->container->extend('taskLexer', function($taskLexer, $c) {
        $taskLexer->withFilter(TaskBoardDateFilter::getInstance($c)->setDateParser($c['dateParser']));
        return $taskLexer;
    });
}
```

## Application Hooks
Hooks can extend, replace, filter data, or change the default behavior. Each hook is identified by a unique name, e.g., `controller:calendar:user:events`.

### Listen to Hook Events
In your `initialize()` method, call the `on()` method of the class `Kanboard\Core\Plugin\Hook`:

```php
$this->hook->on('hook_name', $callable);
```

The first argument is the name of the hook, and the second is a PHP callable.

### Hooks Executed Only Once
Some hooks can have only one listener, e.g., `model:subtask-time-tracking:calculate:time-spent`.

## Merge Hooks
“Merge hooks” act like the `array_merge` function. The hook callback must return an array, which will be merged with the default one.

Example to add events to the user calendar:

```php
class Plugin extends Base
{
    public function initialize()
    {
        $container = $this->container;
        $this->hook->on('controller:calendar:user:events', function($user_id, $start, $end) use ($container) {
            $model = new SubtaskForecast($container);
            return $model->getCalendarEvents($user_id, $end); // Return new events
        });
    }
}
```

## Asset Hooks
Asset hooks can be used to easily add a new stylesheet or JavaScript file to the layout. You can use this feature to create a theme and override all Kanboard default styles.

Example to add a new stylesheet:

```php
<?php
namespace Kanboard\Plugin\Css;
use Kanboard\Core\Plugin\Base;

class Plugin extends Base
{
    public function initialize()
    {
        $this->hook->on('template:layout:css', array('template' => 'plugins/Css/skin.css'));
    }
}
```

List of asset hooks:
- `template:layout:css`
- `template:layout:js`

## Reference Hooks
Reference hooks pass a variable by reference.

Example:

```php
$this->hook->on('formatter:board:query', function (\PicoDb\Table &$query) {
    $query->eq(TaskModel::TABLE.'color_id', 'red');
});
```

## Template Hooks
Template hooks allow additional content in existing templates.

Example to add new content in the dashboard sidebar:

```php
$this->template->hook->attach('template:dashboard:sidebar', 'myplugin:dashboard/sidebar');
```

Example to attach a template with local variables:

```php
$this->template->hook->attach('template:dashboard:sidebar', 'myplugin:dashboard/sidebar', [
    'variable' => 'foobar',
]);
```

Example to attach a template with a callable:

```php
$this->template->hook->attachCallable('template:dashboard:sidebar', 'myplugin:dashboard/sidebar', function($hook_param1, $hook_param2) {
    return ['new_template_variable' => 'foobar']; // Inject a new variable into the plugin template
});
```
