---
description: Возвращает информацию о балансе члена гильдии в гильдейском банке.
---

# guild.GetMemberBalance

Возвращает информацию о балансе члена гильдии в гильдейском банке.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
guild.GetMemberBalance( memberId: ObjectId ): number
```

Функция возвращает баланс члена гильдии в гильдейском банке.

## Список параметров

- **`memberId`** `(ObjectId|nil)` - идентификатор члена гильдии, если `nil`, то возвращает баланс аватара.

## Возвращаемые значения

Возвращает `number(integer)` - баланс члена гильдии в меди.

## Примеры

### Получение баланса первого члена гильдии

```lua
local members = guild.GetMembers()
if members[ 1 ] then
    local value = guild.GetMemberBalance( members[ 1 ] )
end
```

::: info Описание примера
В примере сначала получается список членов гильдии с помощью функции `guild.GetMembers`. Затем проверяется наличие первого элемента в списке, и если он существует, извлекается его баланс с помощью функции `guild.GetMemberBalance`.
:::

## Смотрите также

- [guild.GetMembers](/api/category/guild/function.guild.GetMembers.md)