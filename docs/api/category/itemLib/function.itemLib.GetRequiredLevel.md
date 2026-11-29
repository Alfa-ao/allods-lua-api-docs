---
description: Получает требуемый уровень для использования предмета.
---

# itemLib.GetRequiredLevel

Получает требуемый уровень для использования предмета.

<Badge type="success" text="18.0.0" />

## Описание

```lua
itemLib.GetRequiredLevel( itemId: ObjectId ): number
```

Получение требуемого уровня для использования предмета.

## Список параметров

- **`itemId`** `(ObjectId)` - идентификатор предмета

## Возвращаемые значения

Возвращает `number` - требуемый уровень персонажа.

## Примеры

### Базовый вызов

```lua
local reqLevel = itemLib.GetRequiredLevel( itemId )
```