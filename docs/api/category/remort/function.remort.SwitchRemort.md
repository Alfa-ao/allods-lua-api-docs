---
description: Переключает на другого альтернативного персонажа.
---

# remort.SwitchRemort

Переключает на другого альтернативного персонажа.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
remort.SwitchRemort( id: number, isAnonymus: boolean )
```

Вызов функции возможен только после получения события `EVENT_REMORT_LIST_GAINED`.

## Список параметров

- **`id`** `(number(int64_t))` - серверный идентификатор персонажа.

- **`isAnonymus`** `(boolean)` - Флаг анонимного переключения. Значение `true` указывает на необходимость анонимного переключения.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Переключение на неактивного персонажа

```lua
if remort.CanGetRemortsList() then
    local remortInfo = remort.GetRemortsList()[ 1 ]
    if remortInfo and not remortInfo.isActive then
        remort.SwitchRemort( remortInfo.id, false )
    end
end
```

::: info Описание примера
В примере проверяется возможность получения списка альтернативных персонажей. Если список доступен, извлекается первый элемент массива. При условии, что информация о персонаже существует и он не является активным, инициируется переключение на него без анонимного режима.
:::

## Смотрите также

- [EVENT_REMORT_LIST_GAINED](/api/events/events.EVENT_REMORT_.md#event-remort-list-gained)
- [remort.CanGetRemortsList](/api/category/remort/function.remort.CanGetRemortsList.md)
- [remort.GetRemortsList](/api/category/remort/function.remort.GetRemortsList.md)