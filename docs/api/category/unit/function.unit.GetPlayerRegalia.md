---
description: Возвращает текущий особый визуальный элемент игрока по типу.
---

# unit.GetPlayerRegalia

Возвращает текущий особый визуальный элемент игрока по типу.

<Badge type="success" text="18.0.0" />

## Описание

```lua
unit.GetPlayerRegalia( 
    playerId: ObjectId, 
    regaliaType: number 
): TitleId|BannerId|PortraitId|nil
```

Функция возвращает особый визуальный элемент (регалию) указанного игрока по её типу. Регалии - это объекты, которые визуально `висят` над игроком или отображаются при наведении: титул, знамя, портрет. Тип запрашиваемой регалии задаётся перечислением `ENUM_PLAYER_REGALIA`.

## Список параметров

- **`playerId`** `(ObjectId)` - идентификатор игрока, должен быть валидным

- **`regaliaType`** `(number(ENUM_PLAYER_REGALIA_*))` - тип запрашиваемой регалии.

## Возвращаемые значения

Возвращает `TitleId` | `BannerId` | `PortraitId` | `nil` - если регалия заданного типа имеется, то возвращается её ресурс, иначе - `nil`.

## Примеры

### Запрос титула игрока

```lua
-- Запросить титул игрока
local titleId = unit.GetPlayerRegalia( playerId, ENUM_PLAYER_REGALIA_TITLE )

-- Вывести имя титула в лог
if titleId then
    LogInfo( titleId:GetInfo().name )
end
```

## Смотрите также

- [EVENT_PLAYER_REGALIA_CHANGED](/api/events/events.EVENT_PLAYER_.md)