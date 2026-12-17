```xml
<!-- #region basic-usage -->
    <Header><!-- Опционально. 
        Наследник > Родитель/Наследник > ... > Родитель. -->
        <isPrototype>true</isPrototype><!-- Опционально. 
            true - Это Родитель, параметры будут унаследованы от него. 
            Виджет-Прототип не может напрямую использоваться в UI. Это шаблон. -->
        <Prototype href="Widget.Prototype.(Widget).xdb" /><!-- Опционально. 
            Виджет родителя, чьи параметры унаследуются -->
        <Variables><!-- Опционально. Передача значений для "родителя" -->
			<PosX>110</PosX><!-- 
                Примерно, название переменной "PosX" со значением "110".
                У родителя (т.е. "prototype") трактуется следующим образом:
                <Placement>
                    <X>
                        <Align>WIDGET_ALIGN_LOW</Align>
                        <Pos var="PosX" />
                        <Size>150</Size>
                    </X>
                </Placement> -->
		</Variables>
    </Header>
<!-- #endregion basic-usage -->
```