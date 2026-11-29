---
description: Проверяет, находится ли игрок на одном сервере с аватаром.
---

# unit.IsPlayerSameShard

Проверяет, находится ли игрок на одном сервере с аватаром.

<Badge type="success" text="18.0.0" />

## Описание

```lua
unit.IsPlayerSameShard( playerId: ObjectId ): boolean
```

Проверка нахождения игрока на одном сервере с аватаром.

## Список параметров

- **`playerId`** `(ObjectId)` - Идентификатор игрока.

## Возвращаемые значения

Возвращает `boolean` - true, если на одном сервере.

## Примеры

### Проверка цели

```lua
local targetId = avatar.GetTarget()

if targetId then
    local targetIsPlayer = object.IsPlayer( targetId )
    local isSameShard = targetIsPlayer and unit.IsPlayerSameShard( targetId )
    LogInfo( targetIsPlayer and (isSameShard and "Target player on your shard" or "Target player on other shard") or "Target not a player" )
end
```

::: info Описание примера
Пример демонстрирует получение цели, проверку того, является ли она игроком, и определение нахождения на одном сервере с использованием вложенных условий.
:::

## Смотрите также

- [avatar.GetTarget](/api/category/avatar/function.avatar.GetTarget.md)
- [object.IsPlayer](/api/category/object/function.object.IsPlayer.md)