---
description: Возвращает группу связанных ресурсов стейта.
---

# common.GetStateRelatedResourceGroup

Возвращает группу связанных ресурсов стейта.

<Badge type="success" text="18.0.0" />

## Описание

```lua
common.GetStateRelatedResourceGroup( sysGroup: string, optional: boolean|nil )
```

Функция возвращает группу связанных ресурсов стейта. В пользовательских дополнениях доступна только группа `Common`.

## Список параметров

- **`sysGroup`** `(string)` - Идентификатор группы.

- **`optional`** `(boolean|nil)` - Если `true`, то отсутствие искомой группы не считается ошибкой (по умолчанию `false`).

## Возвращаемые значения

Возвращает `RelatedResourcesLua` | `nil` - Группа связанных ресурсов или `nil`, если у аддона таковой нет.

## Примеры

### Базовый вызов

```lua
local relatedResources = common.GetStateRelatedResourceGroup( "Common", false )
```