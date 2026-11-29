---
description: Возвращает список доступных особых визуальных элементов персонажа запрошенного типа.
---

# avatar.GetRegaliaList

Возвращает список доступных особых визуальных элементов персонажа запрошенного типа.

<Badge type="success" text="18.0.0" />

## Описание

```lua
avatar.GetRegaliaList( regaliaType: number ): table
```

Типы регалий необходимо искать в перечислении `ENUM_PLAYER_REGALIA`.

## Список параметров

- **`regaliaType`** `(number)` - Тип запрашиваемой регалии (используются константы из `ENUM_PLAYER_REGALIA_*`).

## Возвращаемые значения

Возвращает `table` (индексированный с `1`) - список доступных регалий указанного типа. Элементами списка выступают `TitleId`, `BannerId` или `PortraitId` в зависимости от запрошенного типа.

## Примеры

### Получение списка титулов

```lua
LogInfo( avatar.GetRegaliaList( ENUM_PLAYER_REGALIA_TITLE ) )
```

::: info Описание примера
Выводит в лог информацию о списке доступных титулов для текущего аватара.
:::

## Смотрите также

- [ENUM_PLAYER_REGALIA](/api/enums/enums.ENUM_PLAYER_REGALIA.md)
- [EVENT_PLAYER_REGALIA_LIST_CHANGED](/api/events/events.EVENT_PLAYER_.md#event-player-regalia-list-changed)