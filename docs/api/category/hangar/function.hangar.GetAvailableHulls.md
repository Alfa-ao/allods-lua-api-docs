---
description: Возвращает список идентификаторов корпусов, которые можно задать активному кораблю главного игрока.
---

# hangar.GetAvailableHulls

Возвращает список идентификаторов корпусов, которые можно задать активному кораблю главного игрока.

## Описание

```lua
hangar.GetAvailableHulls(): table|nil
```

Функция возвращает индексированную числами от `1` таблицу идентификаторов корпусов, доступных для активного корабля. Если активный корабль отсутствует, функция возвращает `nil`.

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает `table` - индексированную числами от `1` таблицу идентификаторов `(VisualShipId)` корпусов, доступных для активного корабля. Если активного корабля нет, возвращается `nil`.

## Примеры

### Получение списка доступных корпусов

```lua
local hulls = hangar.GetAvailableHulls()
if hulls and hulls[1] then
    local hullInfo = hangar.GetHullInfo( hulls[1] )
end
```

## Смотрите также

- [hangar.GetActiveShipHull](/api/category/hangar/function.hangar.GetActiveShipHull.md)
- [hangar.GetHullInfo](/api/category/hangar/function.hangar.GetHullInfo.md)
- [hangar.SwitchShipMasterHull](/api/category/hangar/function.hangar.SwitchShipMasterHull.md)
- [EVENT_HANGAR_ACTIVE_SHIP_HULLS_CHANGED](/api/events/events.EVENT_HANGAR_.md#event-hangar-active-ship-hulls-changed)