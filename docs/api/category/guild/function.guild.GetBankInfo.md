---
description: Возвращает описание свойств гильдейского банка.
---

# guild.GetBankInfo

Возвращает описание свойств гильдейского банка.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
guild.GetBankInfo(): table|nil
```

Функция возвращает таблицу с описанием свойств гильдейского банка или `nil`, если информация недоступна.

## Список параметров

Параметры отсутствуют.

## Возвращаемые значения

Возвращает таблицу `table` или `nil`.

- **`realMinimumTransaction`** `(number(integer))` - минимальное реальное ограничение в данный момент по величине транзакции в меди.

- **`minimumTransaction`** `(number(integer))` - ограничение на минимальное реальное ограничение по величине транзакции в меди.

- **`maximumTransaction`** `(number(integer))` - максимальное ограничение по величине транзакции в меди.

- **`maximumGuildMoney`** `(number(integer))` - максимальное количество меди в банке.

- **`operationHistorySize`** `(number(integer))` - глубина истории операций.

- **`moneyHistorySize`** `(number(integer))` - глубина истории оплат.

- **`memberHistorySize`** `(number(integer))` - глубина истории по отдельному члену.

- **`guildHistoryPageSize`** `(number(integer))` - максимальное количество записей на одной странице истории операций в банке.

- **`guildHistorySize`** `(number(integer))` - текущее общее количество записей истории операций в банке.

- **`storageTabsLimit`** `(number(integer))` - максимальное число вкладок в хранилище

- **`storageTabSlots`** `(number(integer))` - число слотов во вкладке хранилища

- **`storageTabNameLimit`** `(number(integer))` - максимальная длинна имени вкладки хранилища

- **`storageTabColorsCount`** `(number(integer))` - число цветов вкладок хранилища (не используется интерфейсом)

## Примеры

### Получение реального минимального ограничения транзакции

```lua
local realMinimumTransaction = guild.GetBankInfo().realMinimumTransaction
```