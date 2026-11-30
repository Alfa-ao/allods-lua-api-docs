---
description: Извлекает информацию о качестве предмета.
---

# itemLib.GetQuality

Извлекает информацию о качестве предмета.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
itemLib.GetQuality( itemId: ObjectId ): table
```

Функция возвращает таблицу с информацией о качестве указанного предмета.

## Список параметров

- **`itemId`** `(ObjectId)` - Идентификатор предмета.

## Возвращаемые значения

Возвращает `table` - таблица со следующими полями:

- **`quality`** `(number(ITEM_QUALITY_*))` - Качество предмета.

- **`isNeedVisualize`** `(boolean)` - Флаг, указывающий, требуется ли отображать рамку качества предмета в интерфейсе.

- **`isCursed`** `(boolean)` - Флаг, указывающий, является ли предмет проклятым.

- **`hasSetBonus`** `(boolean)` - Флаг, указывающий, является ли предмет частью набора.

## Примеры

### Получение качества предмета

```lua
local itemQuality = itemLib.GetQuality( itemId )
local quality = itemQuality.quality
```

## Смотрите также

- [ITEM_QUALITY_*](/api/constants/constants.ITEM_QUALITY.md)