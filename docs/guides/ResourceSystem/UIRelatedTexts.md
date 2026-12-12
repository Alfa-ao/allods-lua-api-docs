---
description: UIRelatedTexts
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<UIRelatedTexts>
    <items><!-- Обязательно. UITextResource[] -->
        <Item>
            <name>name</name><!-- Обязательно. string -->
            <resource href="name.txt" /><!-- Обязательно. TextFileRef -->
        </Item>
    </items>
    <mergePolicy>APPEND_ONLY</mergePolicy><!-- Опционально. 
    enum UIRelatedResourcesMergePolicy - Политика мержа ресурсов при наличии в аддоне 
    более одной группы с одинаковым именем. 
    Значения: APPEND_ONLY, APPEND_AND_REPLACE, DENY. -->
</UIRelatedTexts>
```