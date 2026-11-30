---
description: Возвращает права члена гильдии.
---

# guild.GetRights

Возвращает права члена гильдии.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
guild.GetRights( memberId: ObjectId ): table
```

Функция возвращает таблицу с правами члена гильдии.

## Список параметров

- **`memberId`** `(ObjectId)` - Идентификатор члена гильдии.

## Возвращаемые значения

Возвращает `table` - таблица `(hash_set<GUILD_MEMBER_RIGHT>)` с правами игрока, ключ - номер права, значение - true.

## Примеры

### Получение прав члена гильдии

```lua
local rigths = guild.GetRights( memberId )
```

## Смотрите также

- [GUILD_MEMBER_RIGHT](/api/constants/constants.GUILD_MEMBER_RIGHT.md)