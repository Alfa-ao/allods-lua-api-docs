---
description: Получить историю операций в гильдии.
---

# guild.GetOperationHistory

Получить историю операций в гильдии.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
guild.GetOperationHistory( historyType: number ): table
```

Функция возвращает историю операций в гильдии.

## Список параметров

- **`historyType`** `(number(ENUM_GuildHistoryType_*))` - тип истории

## Возвращаемые значения

Возвращает `table of tables` - список (индексирован с `1`), каждый элемент - таблица, поля зависят от типа истории:


- Для `ENUM_GuildHistoryType_Money`:
    - **`balanceChange`** `(number(int64_t))` - величина транзакции в меди.
    - **`comment`** `(WString)` - комментарий при проведении операции.
    - **`operationType`** `(number(ENUM_MoneyChangeReason_*))` - тип изменения баланса.
    - **`sysOperationType`** `(string(ENUM_MoneyChangeReason_...))` - тип изменения баланса.
    - **`timeMs`** `(number(int64_t))` - время транзакции (unix timestamp, в часовом поясе клиента).
    - **`actorMemberId`** `(ObjectId|nil)` - если информация доступна, то идентификатор члена гильдии, производившего операцию.
    - **`actorMemberName`** `(WString|nil)` - если информация доступна, то имя члена гильдии.
    - **`members`** `(table[1] of tables)` - игроки попавшие в транзакцию, поля:
        - **`id`** `(ObjectId|nil)` - если информация доступна, то идентификатор члена гильдии.
        - **`name`** `(WString|nil)` - если информация доступна, то имя члена гильдии.
    - **`ranks`** `(table[1] of number(int32_t))` - индексы рангов гильдии, попавших в транзакцию.
    - **`tabards`** `(table[1] of number(ENUM_TabardType_*))` - накидки гильдии, носители которых попали в транзакцию.



- Для `ENUM_GuildHistoryType_Items`:
    - **`operationType`** `(number(ENUM_GuildItemOperationType_*))` - тип операции.
    - **`tabIndex`** `(number(int32_t))` - индекс вкладки хранилища.
    - **`timeMs`** `(number(int64_t))` - время транзакции (unix timestamp, в часовом поясе клиента).
    - **`actorMemberId`** `(ObjectId|nil)` - если информация доступна, то идентификатор члена гильдии, производившего операцию.
    - **`actorMemberName`** `(WString|nil)` - если информация доступна, то имя члена гильдии.
    - **`itemId`** `(ObjectId)` - идентификатор предмета. Состояние сохраняется на момент операции.



- Для `ENUM_GuildHistoryType_Vendor`:
    - **`vendorName`** `(WString)` - имя продавца
    - **`timeMs`** `(number(int64_t))` - время транзакции (unix timestamp, в часовом поясе клиента)
    - **`actorMemberId`** `(ObjectId|nil)` - если информация доступна, то идентификатор члена гильдии, производившего операцию
    - **`actorMemberName`** `(WString|nil)` - если информация доступна, то имя члена гильдии
    - **`itemId`** `(ObjectId)` - идентификатор предмета. Состояние сохраняется на момент операции.

## Примеры

### Получение истории операций

```lua
function history:OnServerResponse( eventData )
    LogInfo( guild.GetOperationHistory( eventData.historyType ) )
end
```

## Смотрите также

- [ENUM_MoneyChangeReason](/api/enums/enums.ENUM_MoneyChangeReason.md)
- [ENUM_TabardType](/api/enums/enums.ENUM_TabardType.md)
- [ENUM_GuildItemOperationType](/api/enums/enums.ENUM_GuildItemOperationType.md)