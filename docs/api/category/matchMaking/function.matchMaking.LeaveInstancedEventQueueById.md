---
description: Выводит аватар из очереди на инстанс-ивент.
---

# matchMaking.LeaveInstancedEventQueueById

Выводит аватар из очереди на инстанс-ивент.

## Описание

::: danger VERSION: <Badge type="warning" text="18.0.0" />

DEPRECATED: Функция устарела и помечена к удалению, используйте `matchMaking.LeaveInstancedEventQueue`

```lua
matchMaking.LeaveInstancedEventQueueById( eventResourceId: InstancedEventResourceId )
```
:::

Функция выводит аватар из очереди на инстанс-ивент. Если аватар не находится в очереди на заданный инстанс-ивент, вызов функции считается ошибкой.

## Список параметров

- **`eventResourceId`** `(InstancedEventResourceId)` - Идентификатор ресурса соответствующего инстанс-ивента.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Выход из очереди на инстанс-ивент

```lua
matchMaking.LeaveInstancedEventQueueById( eventResourceId )
```

## Смотрите также

- [InstancedEventResourceId](/api/types/InstancedEventResourceId.md)