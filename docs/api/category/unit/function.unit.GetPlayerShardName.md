---
description: Возвращает имя сервера игрока.
---

# unit.GetPlayerShardName

Возвращает имя сервера игрока.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
unit.GetPlayerShardName( playerId : ObjectId ): WString
```

Функция возвращает имя сервера, на котором находится игрок с указанным идентификатором.

## Список параметров

- **`playerId `** `(ObjectId)` - Идентификатор игрока.

## Возвращаемые значения

Возвращает `WString` - имя сервера.

## Примеры

### Получение имени шарда игрока

```lua
local shardName = unit.GetPlayerShardName( avatar.GetId() )
LogInfo( "Вы играете на сервере", shardName )
```