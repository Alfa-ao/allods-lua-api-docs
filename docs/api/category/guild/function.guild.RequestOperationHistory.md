---
description: Запрашивает с сервера историю операций в гильдии по типу.
---

# guild.RequestOperationHistory

Запрашивает с сервера историю операций в гильдии по типу.

<Badge type="success" text="18.0.0" />

## Описание

```lua
guild.RequestOperationHistory( historyType: number, page: number, orderBy: number, rearOrder: boolean )
```

Ответ приходит в событие `EVENT_GUILD_OPERATION_HISTORY_READY`.

::: warning Замечание
Данные о размере истории доступны в `guild.GetHistoryInfo`. Сервер игнорирует запрос невалидной страницы.
:::

## Список параметров

- **`historyType`** `(number(ENUM_GuildHistoryType_*))` - тип истории

- **`page`** `(number)` - номер страницы. Для получения ответа находится в диапазоне `[1 .. math.ceil( size / pageSize )]`

- **`orderBy`** `(number(ENUM_*))` - критерий сортировки

::: info Перечисление
Допустимые варианты для orderBy:

Для `ENUM_GuildHistoryType_Money`: 
- `ENUM_GuildHistoryOrder_*`
Для `ENUM_GuildHistoryType_Items`: 
- `ENUM_GuildItemsHistoryOrder_TIME`
- `ENUM_GuildItemsHistoryOrder_AVATAR`
- `ENUM_GuildItemsHistoryOrder_OPERATION`
- `ENUM_GuildItemsHistoryOrder_TAB`
Для `ENUM_GuildHistoryType_Vendor`: 
- `ENUM_GuildItemsHistoryOrder_TIME`
- `ENUM_GuildItemsHistoryOrder_AVATAR`
- `ENUM_GuildItemsHistoryOrder_VENDOR`
:::

- **`rearOrder`** `(boolean)` - обратный порядок

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Базовый вызов

```lua
guild.RequestOperationHistory( ENUM_GuildHistoryType_Money )
```

## Смотрите также

- [EVENT_GUILD_OPERATION_HISTORY_READY](/api/events/events.EVENT_GUILD_.md#event-guild-operation-history-ready)
- [guild.GetHistoryInfo](/api/category/guild/function.guild.GetHistoryInfo.md)
- [ENUM_GuildHistoryType](/api/enums/enums.ENUM_GuildHistoryType.md)
- [ENUM_GuildHistoryOrder](/api/enums/enums.ENUM_GuildHistoryOrder.md)
- [ENUM_GuildItemsHistoryOrder](/api/enums/enums.ENUM_GuildItemsHistoryOrder.md)