---
description: Устанавливает параметры вкладки хранилища.
---

# guild.SetStorageTabParams

Устанавливает параметры вкладки хранилища.

<Badge type="success" text="18.0.0" />

## Описание

```lua
guild.SetStorageTabParams( tabIndex: number, name: WString, colorIndex: number, ranksMap: table )
```

Требует существования хранилища и вкладки, а также наличия у аватара права `GUILD_MEMBER_RIGHT_MANAGE_GUILD_STORAGE`.

## Список параметров

- **`tabIndex`** `(number)` - индекс вкладки.

- **`name`** `(WString)` - имя вкладки, может быть пустым, не должно содержать нецензурных выражений.

- **`colorIndex`** `(number)` - индекс цвета вкладки, не используется интерфейсом, можно передать `0`.

- **`ranksMap`** `(table)` - ранги, которым доступны операции со вкладкой, в список обязательно должен быть включен лидер и казначей.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Установка параметров вкладки

```lua
if guild.HasStorage() and guild.HasRight( GUILD_MEMBER_RIGHT_MANAGE_GUILD_STORAGE ) then
    guild.SetStorageTabParams( 1, GetEWs(), 0, { [ guild.GetRankInfo( 0 ).resource ] = true, [ guild.GetRankInfo( 1 ).resource ] = true } )
end
```

::: info Описание примера
Проверяет наличие хранилища и прав доступа перед изменением параметров вкладки.
:::

## Смотрите также

- [GUILD_MEMBER_RIGHT_MANAGE_GUILD_STORAGE](/api/constants/constants.GUILD_MEMBER_RIGHT.md)