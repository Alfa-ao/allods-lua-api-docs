---
description: Выделяет юнит заданными декалью и цветом типа Color.
---

# unit.Select

Выделяет юнит заданными декалью и цветом типа Color.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
unit.Select( unitId: ObjectId, visible: boolean, decalId: DecalObjectId, color: Color | nil, thickness: float | nil )
```

Функция выделяет заданными декалью и цветом типа `Color`.

## Список параметров

- **`unitId`** `(ObjectId)` - Идентификатор юнита.

- **`visible`** `(boolean)` - Определяет, показать или убрать выделение.

- **`decalId`** `(DecalObjectId|nil)` - идентификатор декали, должен быть задан если `visible == true`.

- **`color`** `(Color|nil)` - цвет выделения, должен быть задан если `visible == true`.

- **`thickness`** `(float|nil)` - толщина, должна быть задана если `visible == true`.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Управление выделением юнита

```lua
local color = { r = 1, g = 1, b = 1, a = 0 }
local decalId = common.GetStateRelatedResourceGroup( "Common" ):GetResource( "TargetSelect", ENUM_UIAliasResourceType_DecalTemplate )
unit.Select( unitId, true, decalId, color, 2 )

unit.Select( unitId, false, nil, nil, nil )
```

## Смотрите также

- [Color](/api/types/LuaApi.md)