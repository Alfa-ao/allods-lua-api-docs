---
description: WidgetLayerTiledTexture
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<WidgetLayerTiledTexture>
    <BlendEffect>BLEND_EFFECT_ALPHABLND</BlendEffect><!-- Опционально. 
    enum BlendEffectType 
    Значения: 
        BLEND_EFFECT_ALPHABLND, 
        BLEND_EFFECT_HIGHLIGHT, 
        BLEND_EFFECT_ADD, 
        BLEND_EFFECT_MULTIPLY, 
        BLEND_EFFECT_REPLACE. -->
    <Color>0xffffffff</Color><!-- Опционально. number (integer) Формат: 0xAARRGGBB. -->
    <Grayed>false</Grayed><!-- Опционально. boolean -->
    <flatPlacement>false</flatPlacement><!-- Опционально. 
    boolean - Использовать точное позиционирование текстуры (мелкие детали могут размазываться) 
    или дискретное (с шагом в пиксел, максимальная четкость). -->
    <lazyLoad>false</lazyLoad><!-- Опционально. 
    boolean - Позволяет использовать отложенную загрузку текстур для данного слоя. -->
    <Layout><!-- Опционально. WidgetLayerTiledLayout -->
        <BottomY>0</BottomY><!-- Опционально. number (integer) -->
        <LeftX>0</LeftX><!-- Опционально. number (integer) -->
        <MiddleX>0</MiddleX><!-- Опционально. number (integer) -->
        <MiddleY>0</MiddleY><!-- Опционально. number (integer) -->
        <RightX>0</RightX><!-- Опционально. number (integer) -->
        <TopY>0</TopY><!-- Опционально. number (integer) -->
    </Layout>
    <layoutTypeX>WIDGET_LAYER_TILED_LAYOUT_TYPE_TILED</layoutTypeX><!-- Опционально. 
    enum WidgetLayerTiledLayoutType - Способ вывода текстуры по X 
    (черепица, растягивание промежуточных элементов). 
    Значения: 
        WIDGET_LAYER_TILED_LAYOUT_TYPE_TILED, 
        WIDGET_LAYER_TILED_LAYOUT_TYPE_SCALED. -->
    <layoutTypeY>WIDGET_LAYER_TILED_LAYOUT_TYPE_TILED</layoutTypeY><!-- Опционально. 
    enum WidgetLayerTiledLayoutType - Способ вывода текстуры Y 
    (черепица, растягивание промежуточных элементов). 
    Значения: 
        WIDGET_LAYER_TILED_LAYOUT_TYPE_TILED, 
        WIDGET_LAYER_TILED_LAYOUT_TYPE_SCALED. -->
    <textureItem href="UISingleTexture.(UISingleTexture).xdb" /><!-- Опционально. UITextureItem -->
</WidgetLayerTiledTexture>
```