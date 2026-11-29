---
description: Проверяет наличие durationBuff у спелла в ресурсе.
---

# spellLib.HasDurationBuff

Проверяет наличие `durationBuff` у спелла в ресурсе.

## Описание

::: danger VERSION: [<Badge type="danger" text="18.0.0" />](/changelog/18.0.0.md#18.0.0-spellLib._DurationBuff)

Функция удалена.

```lua
spellLib.HasDurationBuff( spellId: SpellId ): boolean
```
:::

Проверяет только ресурс, что является константой для заданного спелла. Не ищет какие-либо бафы на каких-либо объектах. `durationBuff` - специальный бафф, связанный со спеллом, оставшееся время действия которого надлежит показывать на иконке спелла в панели действий, например время жизни механизмов инженера.

## Список параметров

- **`spellId`** `(SpellId)` - Id умения.

## Возвращаемые значения

Возвращает `boolean` - наличие `durationBuff` у спелла в ресурсе.

## Примеры

### Базовый вызов

```lua
local hasDurationBuff = spellLib.HasDurationBuff( spellId )
```