---
description: Обновляет позицию виджета.
---

# WidgetSafe:Reposition

Обновляет позицию виджета.

<Badge type="success" text="18.0.0" />

## Описание

```lua
WidgetSafe:Reposition( includeContainers: boolean|nil )
```

Функция выполняет обновление позиции виджета и предназначена для тонких оптимизаций. Использование без понимания работы приводит к неожиданным результатам.

Валидные варианты использования:

- После операций с флагом `skipReposition` (`CreateChildByDesc`, `AddChild`, `SetPlacementPlain`).

- При необходимости получения размера виджета с плавающим размером `SIZING_INTERNAL`, `SIZING_CHILDREN` сразу (в том же кадре) после изменения содержимого.

::: warning Замечание
флаг `includeContainers` это жуткое колдунство, если он вам понадобился, то что-то очень сильно пошло не так
:::

## Список параметров

- **`includeContainers`** `(boolean|nil)` - при значении `true` немедленно репозиционирует все ожидающие репозиции контейнеры в цепочке родителей виджета.

## Возвращаемые значения

Возвращает `WidgetSafe` - ссылку на виджет.

## Примеры

### Принудительное обновление позиции

```lua
widget:SetPlacementPlain( { posX = 123 }, true )
--- ...
widget:SetPlacementPlain( { sizeX = 456 }, true )
widget:Reposition()
```

::: info Описание примера
Пример демонстрирует последовательное изменение параметров размещения с последующим принудительным обновлением позиции виджета.
:::

## Смотрите также
- [CreateChildByDesc](/api/category/widget/Widget/method.CreateChildByDesc.md)
- [AddChild](/api/category/widget/Widget/method.AddChild.md)
- [SetPlacementPlain](/api/category/widget/Widget/method.GetPlacementPlain.md)