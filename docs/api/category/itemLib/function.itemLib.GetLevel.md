---
description: Возвращает уровень предмета.
---

# itemLib.GetLevel

Возвращает уровень предмета.

<Badge type="warning" text="18.0.0" />

## Описание

```lua
itemLib.GetLevel( itemId: ObjectId ): number, boolean
```

Функция извлекает уровень предмета и состояние флага отображения этого уровня на иконке.

## Список параметров

- **`itemId`** `(ObjectId)` - Идентификатор предмета.

## Возвращаемые значения

- `number(int32_t)` - Уровень предмета.

- `boolean` - Состояние флага `forceShowLevel` в ресурсе предмета (используется для отображения уровня на слоте).

## Примеры

### Отображение уровня на иконке предмета

```lua
local level, showOnIcon = itemLib.GetLevel( itemId )
if showOnIcon then
    self.wtTopRightCount:SetVal( "value", IntWs( level ) )
    self.wtTopRightIcon:Show( true )
else
    self.wtTopRightIcon:Show( false )
end
```
