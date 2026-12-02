---
description: Возвращает системное имя категории предмета.
---

# itemLib.GetCategorySysName

Возвращает системное имя категории предмета.

<Badge type="success" text="18.0.0" />

## Описание

```lua
itemLib.GetCategorySysName( itemId: ObjectId ): string | nil
```

Функция возвращает системное имя категории, к которой относится предмет.

## Список параметров

- **`itemId`** `(ObjectId)` - идентификатор предмета.

## Возвращаемые значения

Возвращает `string` - системное имя категории, `nil` при отсутствии категории.

## Примеры

```lua
local itemCategorySysName = itemLib.GetCategorySysName( itemId )
```