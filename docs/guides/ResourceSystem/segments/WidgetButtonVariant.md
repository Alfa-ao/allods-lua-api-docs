```xml
<!-- #region basic-usage -->
    <Variants><!-- Опционально. WidgetButtonVariant[] -->
        <Item>
            <LayerHighlight href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
            WidgetLayer - Текстура подсветки -->
            <PushedOffset x="0" y="0" /><!-- Опционально. vec2 -->
            <Reaction></Reaction><!-- Опционально. 
            string - Main reaction (for left mouse button down/up) -->
            <ReactionOnUp>false</ReactionOnUp><!-- Опционально. boolean -->
            <ReactionRightClick></ReactionRightClick><!-- Опционально. 
            string - Reaction for right mouse button down/up -->
            <StateDisabled><!-- Опционально. WidgetButtonState -->
                <FormatFileRef href="" /><!-- Опционально. 
                TextFileRef - форматирование текста (стиль оформления, тег подстановки) -->
                <LayerMain href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                WidgetLayer - основная текстура -->
            </StateDisabled>
            <StateHighlighted><!-- Опционально. WidgetButtonState -->
                <FormatFileRef href="" /><!-- Опционально. 
                TextFileRef - форматирование текста (стиль оформления, тег подстановки) -->
                <LayerMain href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                WidgetLayer - основная текстура -->
            </StateHighlighted>
            <StateNormal><!-- Опционально. WidgetButtonState -->
                <FormatFileRef href="" /><!-- Опционально. 
                TextFileRef - форматирование текста (стиль оформления, тег подстановки) -->
                <LayerMain href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                WidgetLayer - основная текстура -->
            </StateNormal>
            <StatePushed><!-- Опционально. WidgetButtonState -->
                <FormatFileRef href="" /><!-- Опционально. 
                TextFileRef - форматирование текста (стиль оформления, тег подстановки) -->
                <LayerMain href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                WidgetLayer - основная текстура -->
            </StatePushed>
            <StatePushedHighlighted><!-- Опционально. WidgetButtonState -->
                <FormatFileRef href="" /><!-- Опционально. 
                TextFileRef - форматирование текста (стиль оформления, тег подстановки) -->
                <LayerMain href="WidgetLayerSimpleTexture.(WidgetLayerSimpleTexture).xdb" /><!-- Опционально. 
                WidgetLayer - основная текстура -->
            </StatePushedHighlighted>
            <TextFileRef href="" /><!-- Опционально. 
            TextFileRef - Текст кнопки без оформления -->
            <reactionDblClick></reactionDblClick><!-- Опционально. 
            string - Reaction for left mouse button double-click (if not ignored at all) -->
            <reactionWheelClick></reactionWheelClick><!-- Опционально. 
            string - Reaction for wheel click -->
            <soundOver href="UIWidgetSound.(UIWidgetSound).xdb" /><!-- Опционально. 
            WidgetSoundBase - Звук, воспроизводимый при наведении на кнопку -->
            <soundPress href="UIWidgetSound.(UIWidgetSound).xdb" /><!-- Опционально. 
            WidgetSoundBase - Звук, воспроизводимый при нажатии на кнопку -->
        </Item>
    </Variants>
<!-- #endregion basic-usage -->
```