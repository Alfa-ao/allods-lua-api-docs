---
description: Возвращает список идентификаторов существующих инстанс-ивентов.
---

# matchMaking.GetEvents

Возвращает список идентификаторов существующих инстанс-ивентов.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
matchMaking.GetEvents(): table | nil
```

Функция возвращает таблицу с идентификаторами существующих инстанс-ивентов или `nil`, если информация отсутствует.

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает `table of ObjectId` | `nil` - если есть информация о существующих инстанс-ивентах, то таблица, индексируемая от `1`, каждое поле содержит id инстанс-ивента; если нет, то `nil`

## Примеры

### Получение информации о первом инстанс-ивенте

```lua
local eventsList = matchMaking.GetEvents()
if eventsList then
    LogInfo( matchMaking.GetEventInfo( eventsList[ 1 ] ) )
end
```

## Смотрите также

- [matchMaking.GetEventInfo](/api/category/matchMaking/function.matchMaking.GetEventInfo.md)