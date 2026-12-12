---
description: UIRelatedWidgets
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<UIRelatedWidgets>
    <items><!-- Обязательно. UIWidgetResource[] -->
        <Item>
            <name>window</name><!-- Обязательно. string -->
            <widget href="WidgetPanel.(WidgetPanel).xdb" /><!-- Обязательно. Widget -->
        </Item>
    </items>
    <mergePolicy>APPEND_ONLY</mergePolicy><!-- Опционально. 
    enum UIRelatedResourcesMergePolicy - Политика мержа ресурсов при наличии в аддоне 
    более одной группы с одинаковым именем. 
    Значения: APPEND_ONLY, APPEND_AND_REPLACE, DENY. -->
</UIRelatedWidgets>
```