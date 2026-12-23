---
description: Возвращает список идентификаторов контекстных действий.
---

# avatar.GetContextActions

Возвращает список идентификаторов контекстных действий.

## Описание

```lua
avatar.GetContextActions( withMount: boolean|nil ): table
```

Функция возвращает список идентификаторов контекстных действий отображаемой панели `Z` `X` `C` и т.д.. В списке перечислены идентификаторы созданных экземпляров контекстных действий.

Если список меняется, то приходит [EVENT_CONTEXT_ACTIONS_CHANGED](/api/events/events.EVENT_CONTEXT_.md#event-context-actions-changed).

## Список параметров

- **`withMount`** `(boolean|nil)` - `true` добавлять контекстные действия маунта. По умолчанию `true`.

## Возвращаемые значения

Возвращает таблицу `table of ObjectId` - Индексация начинается с `1`. Cписок идентификаторов экземпляров контекстных действий.

## Примеры

```lua
local contextActions = avatar.GetContextActions()
for i = 1, #contextActions do
    local actionInfo = avatar.GetContextActionInfo( contextActions[ i ] )
    if actionInfo then
        local enabled = actionInfo.enabled
    end
end
```

## Смотрите также

- [avatar.GetContextActionShortInfo](/api/category/avatar/function.avatar.GetContextActionShortInfo.md)
- [avatar.GetContextActionCooldown](/api/category/avatar/function.avatar.GetContextActionCooldown.md)
- [EVENT_CONTEXT_ACTIONS_CHANGED](/api/events/events.EVENT_CONTEXT_.md#event-context-actions-changed)