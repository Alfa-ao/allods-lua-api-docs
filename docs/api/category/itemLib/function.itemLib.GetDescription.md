---
description: Возвращает описание предмета.
---

# itemLib.GetDescription

Возвращает описание предмета.

<Badge type="success" text="18.0.0" />

## Описание

```lua
itemLib.GetDescription( itemId: ObjectId ): table
```

Функция возвращает описание предмета с подставленными текущими значениями параметров.

## Список параметров

- **`itemId`** `(ObjectId)` - Идентификатор предмета.

## Возвращаемые значения

Возвращает `table` - таблица с полями:

- **`description`** `(ValuedText|nil)` - Описание с подставленными текущими значениями параметров.

- **`shortDescription`** `(ValuedText|nil)` - Сокращенное описание с подставленными текущими значениями параметров (при наличии).

## Примеры

### Базовый вызов

```lua
local itemDesc = itemLib.GetDescription( itemId ).description
```