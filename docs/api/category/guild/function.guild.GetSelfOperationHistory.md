---
description: Возвращает историю собственных операций в гильдии.
---

# guild.GetSelfOperationHistory

Возвращает историю собственных операций в гильдии.

<Badge type="success" text="18.0.0" />

## Описание

```lua
guild.GetSelfOperationHistory( historyType: number ): table
```

Функция возвращает историю собственных операций в гильдии.

::: warning Замечание
Использование возможно только в обработчике события `EVENT_GUILD_SELF_OPERATION_HISTORY_READY` с соответствующим historyType.

На данный момент собственная история поддерживается только для типа `ENUM_GuildHistoryType_Money`.
:::

## Список параметров

- **`historyType`** `(number(ENUM_GuildHistoryType_*))` - тип истории.

## Возвращаемые значения

Возвращает `table` - список (индексирован с 1), каждый элемент - таблица с полями:

- **`moneyChange`** `(number(integer))` - величина транзакции в меди.

- **`comment`** `(WString)` - комментарий при проведении операции.

- **`timeMs`** `(number(int64))` - время транзакции (unix timestamp, по часовому поясу пользователя).

- **`changeReason`** `(number(ENUM_MoneyChangeReason_*))` - причина транзакции.

- **`sysChangeReason`** `(string(ENUM_MoneyChangeReason_*))` - причина транзакции.

## Примеры

### Запрос истории собственных операций в обработчике события

```lua
function history:OnServerResponse( eventData )
    LogInfo( guild.GetSelfOperationHistory( eventData.historyType ) )
end
```

## Смотрите также

- [EVENT_GUILD_SELF_OPERATION_HISTORY_READY](/api/events/events.EVENT_GUILD_.md#event-guild-self-operation-history-ready)
- [ENUM_GuildHistoryType_*](/api/enums/enums.ENUM_GuildHistoryType.md)
- [ENUM_MoneyChangeReason_*](/api/enums/enums.ENUM_MoneyChangeReason.md)