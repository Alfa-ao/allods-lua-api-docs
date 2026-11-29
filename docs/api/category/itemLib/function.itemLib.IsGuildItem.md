---
description: Определяет, является ли предмет гильдейским.
---

# itemLib.IsGuildItem

Определяет, является ли предмет гильдейским.

<Badge type="success" text="18.0.0" />

## Описание

```lua
itemLib.IsGuildItem( itemId: ObjectId ): boolean
```

Проверка предмета на принадлежность к гильдии.

## Список параметров

- **`itemId`** `(ObjectId)` - Идентификатор предмета.

## Возвращаемые значения

Возвращает `boolean` - `true`, если является гильдейским предметом.

## Примеры

### Базовый вызов

```lua
local guildItem = itemLib.IsGuildItem( itemId )
```