---
description: UIRelatedSounds
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<UIRelatedSounds>
    <Items><!-- Обязательно. UISoundResource[] -->
        <Item>
            <name>Sound1</name><!-- Обязательно. string -->
            <resource><!-- Обязательно. Sound2D -->
                <name>SoundExample/Sound1</name><!-- Обязательно. 
                    string - FMOD Sound Event(with group path) -->
                <project href="FMODProject.(FMODProject).xdb" /><!-- Обязательно. 
                    FMODProject - Reference to FMOD Project -->
            </resource>
        </Item>
    </Items>
<!--@include: @/guides/ResourceSystem/segments/UIRelatedResourcesMergePolicy.md#basic-usage-->
</UIRelatedSounds>
```