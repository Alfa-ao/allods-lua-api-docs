---
description: Возвращает системное имя предмета.
---

# itemLib.GetSysName

Возвращает системное имя предмета.

<Badge type="success" text="18.0.0" />

## Описание

```lua
itemLib.GetSysName( itemId: ObjectId ): string
```

Функция возвращает системное имя предмета по его идентификатору.

## Список параметров

- **`itemId`** `(ObjectId)` - идентификатор предмета.

## Возвращаемые значения

Возвращает `string` - системное имя предмета.

## Примеры

### Получение системного имени предмета

```lua
local itemSysName = itemLib.GetSysName( itemId )
```