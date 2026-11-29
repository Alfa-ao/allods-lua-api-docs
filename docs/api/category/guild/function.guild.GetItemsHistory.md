---
description: Запрашивает у сервера историю операций с предметами гильдии постранично.
---

# guild.GetItemsHistory

Запрашивает у сервера историю операций с предметами гильдии постранично.

## Описание

::: danger Удалено

<Badge type="danger" text="18.0.0" />

```lua
guild.GetItemsHistory( page: number, orderBy: number, rearOrder: boolean )
```
:::

В ответ на запрос передается событие `EVENT_GUILD_BANK_OPERATION_RESULT`. При успешном выполнении функции передается событие `EVENT_GUILD_BANK_HISTORY_CHANGED`.

## Список параметров

- **`page`** `(number)` - Интересующая страница, начиная с 1.

- **`orderBy`** `(number)` - Задает параметр сортировки истории. Значения соответствуют перечислению `ENUM_GuildItemsHistoryOrder`.

- **`rearOrder`** `(boolean)` - Задает порядок сортировки. Значение `true` устанавливает обратный порядок, `false` - прямой.

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Запрос истории операций

```lua
-- Запрос третьей страницы истории операций с предметами гильдии,
-- сортировка по времени в прямом порядке
guild.GetItemsHistory( 3, ENUM_GuildItemsHistoryOrder_TIME, false )
```

## Смотрите также

- [guild.GetItemsInfo](/api/category/guild/function.guild.GetItemsInfo.md)
- [EVENT_GUILD_ITEMS_OPERATION_RESULT](/api/events/events.EVENT_GUILD_.md#event-guild-items-operation-result)
- [EVENT_GUILD_ITEMS_HISTORY_CHANGED](/api/events/events.EVENT_GUILD_.md#event-guild-items-history-changed)
- [ENUM_GuildItemsHistoryOrder](/api/enums/enums.ENUM_GuildItemsHistoryOrder.md)