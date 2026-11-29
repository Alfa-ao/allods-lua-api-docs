---
description: Возвращает иконку предмета.
---

# itemLib.GetIcon

Возвращает иконку предмета.

<Badge type="success" text="18.0.0" />

## Описание

```lua
itemLib.GetIcon( itemId: ObjectId ): TextureId|nil
```

Получение текстуры с иконкой предмета.

## Список параметров

- **`itemId`** `(ObjectId)` - идентификатор предмета

## Возвращаемые значения

Возвращает `TextureId` | `nil` - текстура с иконкой предмета.

## Примеры

### Базовый вызов

```lua
local itemIcon = itemLib.GetIcon( itemId )
```