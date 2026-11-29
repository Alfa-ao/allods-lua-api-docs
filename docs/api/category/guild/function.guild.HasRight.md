---
description: Проверяет наличие прав у персонажа в гильдии.
---

# guild.HasRight

Проверяет наличие прав у персонажа в гильдии.

<Badge type="success" text="18.0.0" />

## Описание

```lua
guild.HasRight( right: number ): boolean
```

Осуществляет проверку наличия конкретных прав у персонажа в гильдии.

## Список параметров

- **`right`** `(number(GUILD_MEMBER_RIGHT_*))` - Проверяемое право.

## Возвращаемые значения

Возвращает `boolean` - `true`, если право имеется.

## Примеры

### Проверка права на использование чата гильдии

```lua
if guild.HasRight( GUILD_MEMBER_RIGHT_CHAT ) then
    LogInfo( "Guild chat avilable" )
end
```

## Смотрите также

- [GUILD_MEMBER_RIGHT_*](/api/constants/constants.GUILD_MEMBER_RIGHT.md)