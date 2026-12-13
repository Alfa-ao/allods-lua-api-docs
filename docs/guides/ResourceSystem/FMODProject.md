---
description: FMODProject
---
```xml
<?xml version="1.0" encoding="UTF-8" ?>
<FMODProject>
    <fmodBanks><!-- Опционально. FileRef[] - References to FMOD banks Только чтение. -->
        <Item href="SoundExample.bsb" />
    </fmodBanks>
    <fmodProject href="SoundExample.bev" /><!-- Обязательно. 
        FileRef - References to FMOD project binary Только чтение. -->
    <sourceFile href="" /><!-- Обязательно. FileRef Только чтение. -->
    <sourceFileCRC>0</sourceFileCRC><!-- Обязательно. 
        number (integer) Только чтение. -->
    <eventsInfo><!-- Опционально. EventInfo[] Только чтение. -->
        <Item>
            <bankNames><!-- Обязательно. string[] -->
                <Item>SoundExample.bsb</Item>
            </bankNames>
            <eventName>/SoundExample/Sound2</eventName><!-- Обязательно. string -->
        </Item>
    </eventsInfo>
</FMODProject>
```