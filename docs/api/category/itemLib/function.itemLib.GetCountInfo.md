---
description: Извлекает информацию о количестве зарядов в предмете.
---

# itemLib.GetCountInfo

Извлекает информацию о количестве зарядов в предмете.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
itemLib.GetCountInfo( itemId: ObjectId ): table
```

Функция извлекает и возвращает таблицу с информацией о количестве зарядов в указанном предмете.

## Список параметров

- **`itemId`** `(ObjectId)` - Идентификатор предмета.

## Возвращаемые значения

Возвращает `table` - таблица с информацией о зарядах предмета.

- **`count`** `(number)` - Количество зарядов в предмете.

- **`limit`** `(number)` - Максимальное количество зарядов, возможное для предмета.

## Примеры

### Получение количества зарядов предмета

```lua
local itemCharges = itemLib.GetCountInfo( itemId )
local itemChargesCount = itemCharges.count
```

## Смотрите также

- [itemLib.GetStackInfo](/api/category/itemLib/function.itemLib.GetStackInfo.md)
- [itemLib.GetOverallCount](/api/category/itemLib/function.itemLib.GetOverallCount.md)