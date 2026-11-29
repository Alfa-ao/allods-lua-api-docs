---
description: Определяет, связан ли объект с аватаром.
---

# unit.IsAvatarRelated

Определяет, связан ли объект с аватаром.

[<Badge type="success" text="17.0.01.43" />](/changelog/17.0.0.md#17.0.0-unit.IsAvatarRelated)

## Описание

```lua
unit.IsAvatarRelated( objectId: ObjectId ): boolean
```

Идентификатор обязан быть валидным идентификатором, но не обязан быть валидным идентификатором объекта. При передаче невалидного идентификатора объекта, например идентификатора экземпляра бафа, функция возвращает `false` без ошибок.

::: warning Замечание
При возврате значения `true` гарантируется, что `unitId` является идентификатором валидного юнита.
:::

## Список параметров

- **`objectId`** `(ObjectId)` - Идентификатор объекта.

## Возвращаемые значения

Возвращает `boolean` - `true`, если объект связан с аватаром (он сам, ассистент, наемник, пет и т.п.), `false` в противном случае. Если возвращено `true`, гарантируется, что передан идентификатор валидного юнита.

## Примеры

### Проверка связи с аватаром

```lua
if ( event.casterId and unit.IsAvatarRelated( event.casterId ) ) or
   ( event.targetId and unit.IsAvatarRelated( event.targetId ) )
then
    LogInfo( "Event related to avatar" )
end
```