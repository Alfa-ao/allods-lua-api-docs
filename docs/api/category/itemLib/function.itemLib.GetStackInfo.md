---
description: Извлекает информацию о стеке предмета.
---

# itemLib.GetStackInfo

Извлекает информацию о стеке предмета.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
itemLib.GetStackInfo( itemId: ObjectId ): table
```

Функция извлекает и возвращает таблицу с информацией о количестве и максимальном лимите предметов в стеке.

## Список параметров

- **`itemId`** `(ObjectId)` - уникальный идентификатор предмета.

## Возвращаемые значения

Возвращает `table` - таблица с информацией о стеке:

- **`count`** `(number(integer))` - количество предметов в пачке.

- **`limit`** `(number(integer))` - максимальное количество предметов в пачке.

## Примеры

### Получение количества предметов в стеке

```lua
local itemStack = itemLib.GetStackInfo( itemId )
local itemStackCount = itemStack.count
```

## Смотрите также

- [itemLib.GetOverallStackCount](/api/category/itemLib/function.itemLib.GetOverallStackCount.md)