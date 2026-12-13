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
<!--@include: @/guides/ResourceSystem/segments/UIRelatedResourcesMergePolicy.md#basic-usage-->
</UIRelatedTexts>
```