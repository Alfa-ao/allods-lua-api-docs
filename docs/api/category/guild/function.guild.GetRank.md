---
description: Возвращает ранг члена гильдии.
---

# guild.GetRank

Возвращает ранг члена гильдии.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
guild.GetRank( memberId: ObjectId ): number, rankId
```

Функция извлекает и возвращает ранг члена гильдии по его идентификатору.

## Список параметров

- **`memberId`** `(ObjectId)` - Идентификатор члена гильдии.

## Возвращаемые значения

Возвращает:

- `number(int32_t)` - ранг игрока
- `rankId(ResourceId)` - ресурс ранга игрока

## Примеры

### Получение ранга

```lua
local rank, rankResource = guild.GetRank( memberId )
```