---
description: Меняет корпус активному кораблю главного игрока на заданный.
---

# hangar.SwitchShipMasterHull

Меняет корпус активному кораблю главного игрока на заданный.

## Описание

```lua
hangar.SwitchShipMasterHull( hullId: VisualShipId )
```

Функция меняет корпус активному кораблю главного игрока на заданный. Корпус должен присутствовать в списке, возвращаемом `hangar.GetAvailableHulls()`.

## Список параметров

- **`hullId`** `(VisualShipId)` - Идентификатор корпуса корабля.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Смена корпуса активного корабля

```lua
local hulls = hangar.GetAvailableHulls()
if hulls and hulls[1] then
    hangar.SwitchShipMasterHull( hulls[1] )
end
```

## Смотрите также

- [hangar.GetActiveShip](/api/category/hangar/function.hangar.GetActiveShip.md)
- [hangar.GetActiveShipHull](/api/category/hangar/function.hangar.GetActiveShipHull.md)
- [hangar.GetAvailableHulls](/api/category/hangar/function.hangar.GetAvailableHulls.md)