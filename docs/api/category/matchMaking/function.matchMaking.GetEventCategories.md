---
description: Извлекает список категорий существующих инстанс-ивентов.
---

# matchMaking.GetEventCategories

Извлекает список категорий существующих инстанс-ивентов.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
matchMaking.GetEventCategories(): table
```

Функция возвращает таблицу с идентификаторами категорий существующих инстанс-ивентов. Список сортирован в порядке рекомендуемого отображения.

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает `table[1] of InstancedEventCategoryId` - таблица, индексируемая от `1`, каждое поле содержит ResourceId категории инстанс-ивента.

## Примеры

### Получение списка категорий

```lua
local categories = matchMaking.GetEventCategories()
```

## Смотрите также

- [matchMaking.GetEventsByCategory](/api/category/matchMaking/function.matchMaking.GetEventsByCategory.md)