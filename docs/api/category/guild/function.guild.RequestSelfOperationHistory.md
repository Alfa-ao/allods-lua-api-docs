---
description: Запрашивает с сервера историю собственных операций в гильдии по типу.
---

# guild.RequestSelfOperationHistory

Запрашивает с сервера историю собственных операций в гильдии по типу.

<Badge type="success" text="18.0.0" />

## Описание

```lua
guild.RequestSelfOperationHistory( historyType: number )
```

Запрос с сервера истории собственных операций в гильдии по типу. Ответ приходит в событие `EVENT_GUILD_SELF_OPERATION_HISTORY_READY`.

::: warning Замечание
На данный момент собственная история поддерживается только для типа ENUM_GuildHistoryType_Money.
:::

## Список параметров

- **`historyType`** `(number(ENUM_GuildHistoryType_*))` - тип истории

## Возвращаемые значения

Возвращаемое значение отсутствует.

## Примеры

### Запрос собственных операций

```lua
guild.RequestSelfOperationHistory( ENUM_GuildHistoryType_Money )
```

## Смотрите также

- [EVENT_GUILD_SELF_OPERATION_HISTORY_READY](/api/events/events.EVENT_GUILD_.md#event-guild-self-operation-history-ready)
- [ENUM_GuildHistoryType_Money](/api/enums/enums.ENUM_GuildHistoryType.md)
