---
description: Возвращает системное имя категории предмета.
---

# itemLib.GetCategorySysName

Возвращает системное имя категории предмета.

<Badge type="success" text="18.0.0" />

## Описание

```lua
itemLib.GetCategorySysName( itemId: ObjectId ): ItemCategoryId|nil
```

Функция возвращает системное имя категории, к которой относится предмет.

## Список параметров

- **`itemId`** `(ObjectId)` - идентификатор предмета.

## Возвращаемые значения

Возвращает `ItemCategoryId` | `nil` - id категории, `nil` при отсутствии категории.

## Примеры

### Получение системного имени категории предмета

```lua
local itemCategorySysName = itemLib.GetCategorySysName( itemId )
```