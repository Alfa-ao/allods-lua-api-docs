---
description: WidgetLayerSimpleTexture
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<WidgetLayerSimpleTexture>
    <BlendEffect>BLEND_EFFECT_ALPHABLND</BlendEffect><!-- Опционально. 
    enum BlendEffectType 
    Значения: 
        BLEND_EFFECT_ALPHABLND, BLEND_EFFECT_HIGHLIGHT, 
        BLEND_EFFECT_ADD, BLEND_EFFECT_MULTIPLY, BLEND_EFFECT_REPLACE. -->
    <Color>0xffffffff</Color><!-- Опционально. 
    number (integer) Формат: 0xAARRGGBB. -->
    <Grayed>false</Grayed><!-- Опционально. boolean -->
    <flatPlacement>false</flatPlacement><!-- Опционально. 
    boolean - Использовать точное позиционирование текстуры 
    (мелкие детали могут размазываться) или дискретное (с шагом в пиксел, максимальная четкость). -->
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