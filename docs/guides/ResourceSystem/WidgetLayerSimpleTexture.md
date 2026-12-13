---
description: WidgetLayerSimpleTexture
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<WidgetLayerSimpleTexture>
<!--@include: @/guides/ResourceSystem/segments/BlendEffectType.md#basic-usage-->
    <Color>0xffffffff</Color><!-- Опционально. 
        number (integer) Формат: 0xAARRGGBB. -->
    <Grayed>false</Grayed><!-- Опционально. boolean -->
    <flatPlacement>false</flatPlacement><!-- Опционально. 
        boolean - Использовать точное позиционирование текстуры 
            (мелкие детали могут размазываться) или дискретное 
            (с шагом в пиксел, максимальная четкость). -->
    <lazyLoad>false</lazyLoad><!-- Опционально. 
        boolean - Позволяет использовать отложенную загрузку текстур для данного слоя. -->
    <Scaling>false</Scaling><!-- Опционально. boolean -->
    <textureItem href="UISingleTexture.(UISingleTexture).xdb" /><!-- Опционально. 
        UITextureItem - Текстура. -->
    <textureMask href="UISingleTexture.(UISingleTexture).xdb" /><!-- Опционально. 
        UISingleTexture - Текстура с альфой. 
        Используется для задания маски, по которой будет обрезана основная текстура. -->
</WidgetLayerSimpleTexture>
```