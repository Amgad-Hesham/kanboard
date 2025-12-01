# Avatar Providers

## Registration
```php
$this->avatarManager->register(new CustomAvatarProvider());
```

## Interface
The provider must implement the interface `Kanboard\Core\User\Avatar\AvatarProviderInterface`:

- `render(array $user, $size)`
- `isActive(array $user)`

The `$user` argument is an array that contains the following keys:

```php
[
    'id' => 123,
    'username' => 'admin',
    'name' => 'Administrator',
    'email' => 'me@localhost',
]
```
