---
description: WidgetLayerAnimatedTexture
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<WidgetLayerAnimatedTexture>
    <BlendEffect>BLEND_EFFECT_ALPHABLND</BlendEffect><!-- Опционально. 
    enum BlendEffectType 
    Значения: 
        BLEND_EFFECT_ALPHABLND, BLEND_EFFECT_HIGHLIGHT, 
        BLEND_EFFECT_ADD, BLEND_EFFECT_MULTIPLY, BLEND_EFFECT_REPLACE. -->
    <Color>0xffffffff</Color><!-- Опционально. 
    number (integer) Формат: 0xAARRGGBB. -->
    <Grayed>false</Grayed><!-- Опционально. boolean -->
    <flatPlacement>false</flatPlacement><!-- Опционально. 
    boolean - Использовать точное позиционирование текстуры (мелкие детали могут размазываться) 
    или дискретное (с шагом в пиксел, максимальная четкость). -->
    <lazyLoad>false</lazyLoad><!-- Опционально. 
    boolean - Позволяет использовать отложенную загрузку текстур для данного слоя. -->
    <delayMs>0</delayMs><!-- Обязательно. number (integer) -->
    <frames><!-- Опционально. TextureFrames[] -->
        <Item>
            <rects><!-- Опционально. FrameRect[] - Кадры. -->
                <Item>
                    <centerOffsetX>0</centerOffsetX><!-- Опционально. number - Коррекция центра по горизонтали. -->
                    <centerOffsetY>0</centerOffsetY><!-- Опционально. number - Коррекция центра по вертикали. -->
                    <offsetX>0</offsetX><!-- Обязательно. number (integer) - Отступ по горизонтали. -->
                    <offsetY>0</offsetY><!-- Обязательно. number (integer) - Отступ по вертикали. -->
                    <sizeX>0</sizeX><!-- Обязательно. number (integer) - Размер по горизонтали. -->
                    <sizeY>0</sizeY><!-- Обязательно. number (integer) - Размер по вертикали. -->
                </Item>
            </rects>
            <textureItem href="UISingleTexture.(UISingleTexture).xdb" /><!-- Обязательно. 
            UITextureItem - Текстура. -->
        </Item>
    </frames>
    <playImmidiatly>true</playImmidiatly><!-- Опционально. 
    boolean - Стартовать анимацию сразу после загрузки По умолчанию: true. -->
    <repeatForever>true</repeatForever><!-- Опционально. 
    boolean - Повторять анимацию бесконечно По умолчанию: true. -->
    <scaling>false</scaling><!-- Опционально. boolean -->
    <stopLastFrame>false</stopLastFrame><!-- Опционально. 
    boolean - После остановки анимации показывать последний кадр -->
</WidgetLayerAnimatedTexture>
```