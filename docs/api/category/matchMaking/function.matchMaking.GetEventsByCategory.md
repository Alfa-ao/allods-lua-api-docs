---
description: Получает список идентификаторов существующих инстанс-ивентов, относящихся к выбранной категории.
---

# matchMaking.GetEventsByCategory

Получает список идентификаторов существующих инстанс-ивентов, относящихся к выбранной категории.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
matchMaking.GetEventsByCategory( categoryId: InstancedEventCategoryId, type: string | nil ): table
```

Функция извлекает и возвращает массив идентификаторов существующих инстанс-ивентов, отфильтрованных по заданной категории и типу.

## Список параметров

- **`categoryId`** `(InstancedEventCategoryId)` - Идентификатор категории инстанс-ивентов.

- **`type`** `(string|nil)` - Тип инстанс-ивентов. Принимает значения `pvp` для сражений против других игроков, `pve` для сражений против мобов или `nil` для получения всех сражений.

## Возвращаемые значения

Возвращает `table of ObjectId` - если есть информация о существующих инстанс-ивентах, то таблица, индексируемая от `1`, каждое поле содержит id инстанс-ивента

## Примеры

### Получение списка PvE-ивентов для категории

```lua
local pveEvents = {}
local categories = matchMaking.GetEventCategories()
if categories[1] then
    pveEvents = matchMaking.GetEventsByCategory( categories[1], "pve" )
end
```

## Смотрите также

- [InstancedEventCategoryId](/api/types/InstancedEventCategoryId.md)
- [matchMaking.GetEventCategories](/api/category/matchMaking/function.matchMaking.GetEventCategories.md)