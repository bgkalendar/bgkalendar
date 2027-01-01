<?php require_once('includes.php');?><!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
   <link rel="stylesheet" type="text/css" href="navigation.css" /> 
   <link rel="stylesheet" type="text/css" href="bgkalendar.css" /> 
   <title><?php tr('Българският календар', 'The Bulgarian Calendar', 'Der bulgarische Kalender', 'Болгарский календарь');?></title>
   <style>
    .tochnosttbl
    {
      border-collapse: collapse;
    }
    .tochnosttblhdr
    {
      vertical-align: top;
      border-collapse: collapse;
      border-width: 1px;
      border-color: blue;
      border-style: solid;
      vertical-align: top;
      text-align: right;
      padding-left: 0.5em;
      padding-right: 0.5em;
    }
    .tochnosttblrow
    {
      vertical-align: top;
      border-collapse: collapse;
      border-width: 1px;
      border-color: blue;
      border-style: solid;
      vertical-align: top;
      text-align: right;
    }
    .tochnosttbldata
    {
      vertical-align: top;
      border-collapse: collapse;
      border-width: 1px;
      border-color: blue;
      border-style: solid;
      vertical-align: top;
      text-align: right;
    }

   </style>
<title><?php tr('Точност на българският календар', 'Accuracy of the Bulgarian Calendar', 'Genauigkeit des bulgarischen Kalenders', 'Точность болгарского календаря');?></title>
</head>
<body class="calendarbody">
<?php include('navigation.php');?>
<p>
<ul>
  <li><a href="#tochnost"><?php tr('Точност на календара', 'Accuracy of the Calender', 'Kalendergenauigkeit', 'Точность календаря');?></a>
  <ul>
    <li><a href="#julianski"><?php tr('Юлиански Календар', 'Julian Calendar', 'Julianischer Kalender', 'Юлианский календарь');?></a></li>
    <li><a href="#grigorianski"><?php tr('Григориански Каленар', 'Gregorian Calendar', 'Gregorianischer Kalender', 'Григорианский календарь');?>
</a></li>
    <li><a href="#bulgarski"><?php tr('Древен Български Каленар', 'Ancient Bulgarian Calendar', 'Alter Bulgarischer Kalender', 'Древнеболгарский календарь');?></a></li>
    <li><a href="#obobshtenie"><?php tr('Обобщение', 'Summary', 'Zusammenfassung', 'Обобщение');?></a></li>
  </ul>
</li>
</ul>
<a name="tochnost"><h1><?php tr('Точност на календара', 'Accuracy of the Calender', 'Kalendergenauigkeit', 'Точность календаря');?></h1></a>
<?php if ($lang == 'bg') : ?>
    Твърди се, че Българският Календар е най-точният в света. Това е също и становището на ЮНЕСКО от 1976-та година.
    Дали обаче това наистина е така. Нека проверим. 
    <br/><br/>
    За целта, ще сравним Древния Български Календар с 
    <a href="https://bg.wikipedia.org/wiki/%D0%AE%D0%BB%D0%B8%D0%B0%D0%BD%D1%81%D0%BA%D0%B8_%D0%BA%D0%B0%D0%BB%D0%B5%D0%BD%D0%B4%D0%B0%D1%80">юлианския календар</a> 
    и <a href="https://bg.wikipedia.org/wiki/%D0%93%D1%80%D0%B8%D0%B3%D0%BE%D1%80%D0%B8%D0%B0%D0%BD%D1%81%D0%BA%D0%B8_%D0%BA%D0%B0%D0%BB%D0%B5%D0%BD%D0%B4%D0%B0%D1%80">григорианския календар</a>.
    <br/><br/>
    Ще определяме точността на календара като сравняваме средната продължителност на годината с продължителността на така нареченатта 
    астрономическа тропическа година - времето за което земята прави една пълна обиколка около слънцето - 
    от зимно слънцестоене, до зимно слънцестоене.
    <br/><br/>
    За целите на календарните системи, стойнотта на астрономическатата тропична година се приема за 365,2422 дена или това се равнява на 
    365 дена, 5 часа, 48 минути 46 секунди и 8 стотни от секундата.
    Източник - <a href="https://www.grc.nasa.gov/www/k-12/Numbers/Math/Mathematical_Thinking/calendar_calculations.htm#:~:text=The%20tropical%20year%20is%20the%20period%20of%20time,to%20keep%20track%20of%20seasons%2C%20planting%2C%20and%20harvesting.">НАСА - Календарни изчисления</a>
    
<?php elseif ($lang == 'en') : ?>
    It is claimed that the Bulgarian Calendar is the most accurate calendar in the world. This is also the position expressed by UNESCO in 1976.
    But is this really true? Let us find out.
    <br/><br/>
    To do so, we will compare the Ancient Bulgarian Calendar with the
    <a href="https://bg.wikipedia.org/wiki/%D0%AE%D0%BB%D0%B8%D0%B0%D0%BD%D1%81%D0%BA%D0%B8_%D0%BA%D0%B0%D0%BB%D0%B5%D0%BD%D0%B4%D0%B0%D1%80">Julian Calendar</a>
    and the <a href="https://en.wikipedia.org/wiki/Gregorian_calendar">Gregorian Calendar</a>.
    <br/><br/>
    We will determine the accuracy of each calendar by comparing the average length of its year with the length of the so-called astronomical tropical year — the time it takes the Earth to complete one full revolution around the Sun, from one winter solstice to the next.
    <br/><br/>
    For calendar purposes, the value of the astronomical tropical year is taken to be 365.2422 days, which is equivalent to 365 days, 5 hours, 48 minutes, 46 seconds, and 8 hundredths of a second.
    Source: <a href="https://www.grc.nasa.gov/www/k-12/Numbers/Math/Mathematical_Thinking/calendar_calculations.htm#:~:text=The%20tropical%20year%20is%20the%20period%20of%20time,to%20keep%20track%20of%20seasons%2C%20planting%2C%20and%20harvesting.">NASA – Calendar Calculations</a>
<?php elseif ($lang == 'de') : ?>
    Es wird behauptet, dass der bulgarische Kalender der genaueste Kalender der Welt sei. Dies ist auch die Auffassung der UNESCO aus dem Jahr 1976.
    Stimmt das jedoch wirklich? Finden wir es heraus.
    <br/><br/>
    Zu diesem Zweck vergleichen wir den altbulgarischen Kalender mit dem
    <a href="https://en.wikipedia.org/wiki/Julian_calendar">julianischen Kalender</a>
    und dem <a href="https://de.wikipedia.org/wiki/Gregorianischer_Kalender">gregorianischen Kalender</a>.
    <br/><br/>
    Wir bestimmen die Genauigkeit eines Kalenders, indem wir die durchschnittliche Länge seines Jahres mit der Länge des sogenannten astronomischen tropischen Jahres vergleichen – also mit der Zeit, die die Erde benötigt, um eine vollständige Umlaufbahn um die Sonne zu vollenden, vom einen bis zum nächsten Wintersonnenwendezeitpunkt.
    <br/><br/>
    Für Kalenderzwecke wird der Wert des astronomischen tropischen Jahres mit 365,2422 Tagen angesetzt. Das entspricht 365 Tagen, 5 Stunden, 48 Minuten, 46 Sekunden und 8 Hundertstelsekunden.
    Quelle: <a href="https://www.grc.nasa.gov/www/k-12/Numbers/Math/Mathematical_Thinking/calendar_calculations.htm#:~:text=The%20tropical%20year%20is%20the%20period%20of%20time,to%20keep%20track%20of%20seasons%2C%20planting%2C%20and%20harvesting.">NASA – Kalenderberechnungen</a>
<?php elseif ($lang == 'ru') : ?>
    Утверждается, что болгарский календарь — самый точный в мире. Такого же мнения придерживалась и ЮНЕСКО в 1976 году.
    Но действительно ли это так? Давайте проверим.
    <br/><br/>
    Для этого мы сравним древнеболгарский календарь с
    <a href="https://ru.wikipedia.org/wiki/%D0%AE%D0%BB%D0%B8%D0%B0%D0%BD%D1%81%D0%BA%D0%B8%D0%B9_%D0%BA%D0%B0%D0%BB%D0%B5%D0%BD%D0%B4%D0%B0%D1%80%D1%8C">юлианским календарём</a>
    и <a href="https://ru.wikipedia.org/wiki/%D0%93%D1%80%D0%B8%D0%B3%D0%BE%D1%80%D0%B8%D0%B0%D0%BD%D1%81%D0%BA%D0%B8%D0%B9_%D0%BA%D0%B0%D0%BB%D0%B5%D0%BD%D0%B4%D0%B0%D1%80%D1%8C">григорианским календарём</a>.
    <br/><br/>
    Точность календаря мы будем определять, сравнивая среднюю продолжительность года с продолжительностью так называемого астрономического тропического года — времени, за которое Земля совершает полный оборот вокруг Солнца, от одного зимнего солнцестояния до следующего.
    <br/><br/>
    Для целей календарных систем значение астрономического тропического года принимается равным 365,2422 суток, что соответствует 365 суткам, 5 часам, 48 минутам, 46 секундам и 8 сотым долям секунды.
    Источник: <a href="https://www.grc.nasa.gov/www/k-12/Numbers/Math/Mathematical_Thinking/calendar_calculations.htm#:~:text=The%20tropical%20year%20is%20the%20period%20of%20time,to%20keep%20track%20of%20seasons%2C%20planting%2C%20and%20harvesting.">NASA — Календарные расчёты</a>
<?php endif ?>

<br/><br/>

<div style="border: 1px solid darkgray; border-radius: 1em; background-color: rgb(200,200,200, 0.5); padding: 1em;">
  <span style="font-size: small">(
    <i>
    <?php if ($lang == 'bg') : ?>
        Забележка: Астрономически погледнато съвременната наука изчислява тропическата година между <nobr>8 000</nobr> г. пр. Хс и <nobr>12 000</nobr> г. след Хс по формулата:
    <?php elseif ($lang == 'en') : ?>
        Note: From an astronomical perspective, modern science calculates the tropical year between <nobr>8 000</nobr> BC and <nobr>12 000</nobr> AD using the following formula:
    <?php elseif ($lang == 'de') : ?>
        Anmerkung: Aus astronomischer Sicht berechnet die moderne Wissenschaft das tropische Jahr für den Zeitraum zwischen <nobr>8 000</nobr> v. Chr. und <nobr>12 000</nobr> n. Chr. anhand der folgenden Formel:
    <?php elseif ($lang == 'ru') : ?>
        Примечание: С астрономической точки зрения современная наука рассчитывает продолжительность тропического года в период между <nobr>8 000</nobr> годом до н. э. и <nobr>12 000</nobr> годом н. э. по следующей формуле:
    <?php endif ?>
    </i>
<br/>  <br/>

    365,242 189 669 800 - 6,153 590 ✕ 10<sup>-6</sup>Т - 7,290 ✕ 10<sup>-10</sup>Т<sup>2</sup> + 2,640 ✕ 10<sup>-10</sup>Т<sup>3</sup><br/><br/>

    <?php if ($lang == 'bg') : ?>
        <i>където</i> Т <i>е броят на изминалите столетия от по 365,25 дена, всеки от по <nobr>86 400</nobr> 
        <a href="https://bg.wikipedia.org/wiki/%D0%A1%D0%B5%D0%BA%D1%83%D0%BD%D0%B4%D0%B0">секунди</a> (по ситемата 
        <a href="https://bg.wikipedia.org/wiki/%D0%9C%D0%B5%D0%B6%D0%B4%D1%83%D0%BD%D0%B0%D1%80%D0%BE%D0%B4%D0%BD%D0%B0_%D1%81%D0%B8%D1%81%D1%82%D0%B5%D0%BC%D0%B0_%D0%B5%D0%B4%D0%B8%D0%BD%D0%B8%D1%86%D0%B8">СИ</a>)
        изминали от 1<sup>-ви</sup> Януари 2000 година.<br/>
        Както виждате астрономически тропическата година непрекъснато намалява - става по кратка, но с много бавни темпове.
        <a href="https://en.wikipedia.org/wiki/Tropical_year#Mean_tropical_year_current_value">Източник</a></i>.
    <?php elseif ($lang == 'en') : ?>
        <i>where</i> T <i>is the number of elapsed centuries, each consisting of 365,25 days, with each day containing <nobr>86 400</nobr> 
        <a href="https://en.wikipedia.org/wiki/Second">seconds</a> (according to the 
        <a href="https://en.wikipedia.org/wiki/International_System_of_Units">SI system</a>), elapsed since 1<sup>st</sup> January 2000.<br/>
        As you can see, the astronomical tropical year is continuously decreasing — becoming shorter, but at a very slow rate.
        <a href="https://en.wikipedia.org/wiki/Tropical_year#Mean_tropical_year_current_value">Source</a></i>.
    <?php elseif ($lang == 'de') : ?>
        <i>wobei</i> T <i>die Anzahl der vergangenen Jahrhunderte bezeichnet, wobei jedes Jahrhundert aus 365,25 Tagen besteht 
        und jeder Tag <nobr>86 400</nobr> <a href="https://de.wikipedia.org/wiki/Sekunde">Sekunden</a> 
        umfasst (gemäß dem 
        <a href="https://de.wikipedia.org/wiki/Internationales_Einheitensystem">Internationalen Einheitensystem (SI)</a>),
        gerechnet ab dem 1. Januar 2000.<br/>
        Wie Sie sehen, nimmt das astronomische tropische Jahr kontinuierlich ab — es wird kürzer, allerdings in sehr geringem Maße.
        <a href="https://en.wikipedia.org/wiki/Tropical_year#Mean_tropical_year_current_value">Quelle</a></i>.
    <?php elseif ($lang == 'ru') : ?>
        <i>где</i> T <i>— количество прошедших столетий, каждое из которых состоит из 365,25 суток, по <nobr>86 400</nobr> 
        <a href="https://ru.wikipedia.org/wiki/%D0%A1%D0%B5%D0%BA%D1%83%D0%BD%D0%B4%D0%B0">секунд</a> в каждых сутках (согласно 
        <a href="https://ru.wikipedia.org/wiki/%D0%9C%D0%B5%D0%B6%D0%B4%D1%83%D0%BD%D0%B0%D1%80%D0%BE%D0%B4%D0%BD%D0%B0%D1%8F_%D1%81%D0%B8%D1%81%D1%82%D0%B5%D0%BC%D0%B0_%D0%B5%D0%B4%D0%B8%D0%BD%D0%B8%D1%86">Международной системе единиц (СИ)</a>), прошедших с 1 января 2000 года.<br/>
        Как видите, астрономический тропический год непрерывно сокращается — становится короче, но очень медленными темпами.
        <a href="https://en.wikipedia.org/wiki/Tropical_year#Mean_tropical_year_current_value">Источник</a></i>.
    <?php endif ?>)
</span>
</div>
<br/><br/>


<a name="julianski"><h2><?php tr('Юлиански Календар', 'Julian Calendar', 'Julianischer Kalender', 'Юлианский календарь');?></h2></a>
    <?php if ($lang == 'bg') : ?>
        При юлианския календар имаме (невисокосна) година от 365 дена, като на всеки 4 години (когато номерът на годината се дели на 4 без остатък) 
        годината става високосна от 366 дена, като допълнителният 366<sup>-ти</sup> ден се добавя като допълнителен 29<sup>-ти</sup> ден на месец Февруари.
        <br/><br/>
        Така се получава следната средна продължителност на юлианската година:
    <?php elseif ($lang == 'en') : ?>
        In the Julian Calendar, a (common) year has 365 days. Every 4 years (when the year number is divisible by 4 without a remainder), 
        the year becomes a leap year of 366 days. The additional 366<sup>-th</sup> day is added as an extra 29<sup>-th</sup> day of February.
        <br/><br/>
        This gives us the following average length of the Julian year:
    <?php elseif ($lang == 'de') : ?>
        Im julianischen Kalender hat ein (Gemein-)Jahr 365 Tage. Alle 4 Jahre (wenn die Jahreszahl ohne Rest durch 4 teilbar ist) wird 
        das Jahr zu einem Schaltjahr mit 366 Tagen. Der zusätzliche 366.<sup>-te</sup> Tag wird als zusätzlicher 29.<sup>-ter</sup> 
        Tag im Februar eingefügt.
        <br/><br/>
        Daraus ergibt sich folgende durchschnittliche Länge des julianischen Jahres:
    <?php elseif ($lang == 'ru') : ?>
        В юлианском календаре обычный год состоит из 365 дней. Каждые 4 года (когда номер года делится на 4 без остатка) год становится 
        високосным и состоит из 366 дней. Дополнительный, 366<sup>-ой</sup> день добавляется в виде 29<sup>-го</sup> дня февраля.
        <br/><br/>
        Таким образом, получаем следующую среднюю продолжительность юлианского года:
    <?php endif ?>
<br/><br/>

<div style="display: flex;">

<div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
365 + &nbsp; &nbsp;
</div>

<div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
  <div style="display: inline-block;"> 4</div>
</div>

<div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
&nbsp; &nbsp; = 365,25 <?php tr('дена', 'days', 'Tage', 'дня');?>
</div>

</div>
    <?php if ($lang == 'bg') : ?>
        Така се получава, че средната продължителност на годината при юлианския календар (365,25 дена) е по-голяма от 
        средната продължителност на тропическата година (365,2422 дена) с около 0,0078 дена.
        Това отклонение е 11 минути, 13 секунди и 92 стотни от секундата. Така отклонение от един ден се натрупва за 129 години.
        Това е била причината и при няколко стотин години прилагане на юлианския календар да бъде заменен с григорианския календар.
    <?php elseif ($lang == 'en') : ?>
        Thus, the average length of a year in the Julian Calendar (365,25 days) is greater than the average length of 
        the tropical year (365,2422 days) by approximately 0.0078 days.
        This deviation amounts to 11 minutes, 13 seconds, and 92 hundredths of a second. A deviation of one day therefore accumulates over 129 years.
        This was the reason why, after several centuries of use, the Julian Calendar was replaced by the Gregorian Calendar.
    <?php elseif ($lang == 'de') : ?>
        Somit ist die durchschnittliche Länge eines Jahres im julianischen Kalender (365,25 Tage) um etwa 0,0078 Tage länger als 
        die durchschnittliche Länge des tropischen Jahres (365,2422 Tage).
        Diese Abweichung beträgt 11 Minuten, 13 Sekunden und 92 Hundertstelsekunden. Eine Abweichung von einem Tag sammelt 
        sich somit innerhalb von 129 Jahren an.
        Dies war der Grund dafür, dass der julianische Kalender nach mehreren Jahrhunderten seiner Anwendung durch den 
        gregorianischen Kalender ersetzt wurde.
    <?php elseif ($lang == 'ru') : ?>
        Таким образом, средняя продолжительность года в юлианском календаре (365,25 дня) больше средней продолжительности 
        тропического года (365,2422 дня) примерно на 0,0078 дня.
        Это отклонение составляет 11 минут, 13 секунд и 92 сотых секунды. Таким образом, отклонение в одни сутки 
        накапливается за 129 лет.
        Именно по этой причине после нескольких столетий использования юлианский календарь был заменён григорианским календарём.
    <?php endif ?>


<a name="grigorianski"><h2><?php tr('Григориански Каленар', 'Gregorian Calendar', 'Gregorianischer Kalender', 'Григорианский календарь');?></h2></a>

    <?php if ($lang == 'bg') : ?>
        Григорианския календар е подобен на юлианския, но с две допълнителни правила за високосните години: 
        <ul>
          <li>ако годината се дели на 4 (без остатък) е високосна</li>
          <li>ако обаче се дели на 100 (без остатък), не е високосна</li>
          <li>ако въпреки това се дели на 400 (без остатък) е все пак високосна</li>
        </ul>
        Правилата се прилагат подред и последното, печели с с предимство пред останалите.
        Така за средната продължителност на григорианската година получаваме: 
        <br/><br/>
        Така се получава следната средна продължителност на григорианска година:
    <?php elseif ($lang == 'en') : ?>
        The Gregorian Calendar is similar to the Julian Calendar, but has two additional rules for leap years:
        <ul>
          <li>if the year is divisible by 4 (without a remainder), it is a leap year</li>
          <li>however, if it is divisible by 100 (without a remainder), it is not a leap year</li>
          <li>if, despite this, it is divisible by 400 (without a remainder), it is still a leap year</li>
        </ul>
        The rules are applied in order, and the last rule takes precedence over the others.
        Thus, for the average length of the Gregorian year, we obtain:
        <br/><br/>
        This gives us the following average length of a Gregorian year:
    <?php elseif ($lang == 'de') : ?>
        Der gregorianische Kalender ähnelt dem julianischen Kalender, hat jedoch zwei zusätzliche Regeln für Schaltjahre:
        <ul>
          <li>Ist das Jahr ohne Rest durch 4 teilbar, ist es ein Schaltjahr.</li>
          <li>Ist es jedoch ohne Rest durch 100 teilbar, ist es kein Schaltjahr.</li>
          <li>Ist es trotz dieser Regel ohne Rest durch 400 teilbar, ist es dennoch ein Schaltjahr.</li>
        </ul>
        Die Regeln werden der Reihe nach angewendet, wobei die letzte Regel Vorrang vor den anderen hat.
        Daraus ergibt sich für die durchschnittliche Länge des gregorianischen Jahres:
        <br/><br/>
        Somit erhalten wir folgende durchschnittliche Länge eines gregorianischen Jahres:
    <?php elseif ($lang == 'ru') : ?>
        Григорианский календарь похож на юлианский, но в нём действуют два дополнительных правила определения високосных лет:
        <ul>
          <li>если год делится на 4 без остатка, он является високосным</li>
          <li>однако если он делится на 100 без остатка, он не является високосным</li>
          <li>если же, несмотря на это, он делится на 400 без остатка, он всё-таки является високосным</li>
        </ul>
        Правила применяются последовательно, причём последнее имеет преимущество перед предыдущими.
        Таким образом, для средней продолжительности григорианского года получаем:
        <br/><br/>
        В результате получаем следующую среднюю продолжительность григорианского года:
    <?php endif ?>
<br/><br/>

<div style="display: flex;">
  
  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  365 + &nbsp; &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 4</div>
  </div>


  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 100</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; + &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 400</div>
  </div>


  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; &nbsp; =  
  </div>

</div><br/>
<div style="display: flex;">

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  365 + 0,25 - &nbsp; 
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 100</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; + &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 400</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; &nbsp; =  
  </div>

</div><br/>
<div style="display: flex;">

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  365 + 0,25 - 0,01 + &nbsp; 
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 400</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; &nbsp; =  
  </div>
	
</div><br/>
<div style="display: flex;">

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  365 + 0,25 - 0,01 + 0,0025 =  
  </div>

</div><br/>
<div style="display: flex;">

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  365,2425 <?php tr('дена', 'days', 'Tage', 'дня');?>  
  </div>


</div>
    <?php if ($lang == 'bg') : ?>
      Тук приближението е по-добро. Но все пак григорианската година (365,2425 дена) е по дълга от тропическата година (365,2422 дена) с около 0,0003 дена. 
      Това се равнява на 25 секунди и 92 стотни от секундата. Отклонение от цял ден би се натрупало след <nobr>3 334</nobr> години.
    <?php elseif ($lang == 'en') : ?>
      The approximation here is better. However, the Gregorian year (365,2425 days) is still longer than the tropical year (365,2422 days) 
      by approximately 0,0003 days.
      This is equivalent to 25 seconds and 92 hundredths of a second. A deviation of one full day would accumulate after <nobr>3 334</nobr> years.
    <?php elseif ($lang == 'de') : ?>
      Die Annäherung ist hier besser. Dennoch ist das gregorianische Jahr (365,2425 Tage) um etwa 0,0003 Tage länger als 
      das tropische Jahr (365,2422 Tage).
      Dies entspricht 25 Sekunden und 92 Hundertstelsekunden. Eine Abweichung von einem ganzen Tag würde sich nach <nobr>3 334</nobr> Jahren ansammeln.
    <?php elseif ($lang == 'ru') : ?>
      Здесь приближение лучше. Однако григорианский год (365,2425 дня) всё же длиннее тропического года (365,2422 дня) примерно на 0,0003 дня.
      Это соответствует 25 секундам и 92 сотым секунды. Отклонение в одни полные сутки накопилось бы через <nobr>3 334</nobr> года.
    <?php endif ?>

<a name="bulgarski"><h2><?php tr('Древен Български Каленар', 'Ancient Bulgarian Calendar', 'Alter Bulgarischer Kalender', 'Древнеболгарский календарь');?></h2></a>
    <?php if ($lang == 'bg') : ?>
        Нака видим каква е средната продължителност на годината на Древния Български Календар <a href="kalendar-bg.php">при така направеният модел</a>.
        При него имаме следните правила: 
        <ul>
          <li>на всеки 4 години се добавя високосен ден (31<sup>-ви</sup> ден от Шести месец по Дреяния Български Календар). Виж <a href="kalendar-bg.php#godina">Структура на годината</a> и <a href="kalendar-bg.php#4g">четиригодишен период</a></li>	
          <li>на всеки 420 години се отнемат 3 високосни дена, съответно на 60<sup>-тата</sup>, 180<sup>-тата</sup> и 300<sup>-ната</sup> година. Виж <a href="kalendar-bg.php#60g">звезден ден</a> и <a href="kalendar-bg.php#420g">звездна седмица</a>.</li>
          <li>на всеки 1 680 години се отнема 1 високосен ден. Виж <a href="kalendar-bg.php#1680g">звезден месец</a>.</li>
          <li>на всеки 2 160 години се отнема 1 високосен ден. Виж <a href="kalendar-bg.php#20160g">звездна година</a>.</li>
          <li>на всеки 80 640 години се отнама 1 високосен ден. Виж <a href="kalendar-bg.php#80640g">период от четири звездни години</a>.</li>
          <li>на всеки 10 080 000 години не се отнема високосен ден. Виж <a href="kalendar-bg.php#10080000g">Звездна епоха</a>.</li>
        </ul>	

        Нека изчислим средната продължителкност на Древната Българска година:
    <?php elseif ($lang == 'en') : ?>
        Let us see what the average length of a year in the Ancient Bulgarian Calendar is <a href="kalendar-bg.php">in the model 
          constructed in this way</a>.
        It follows the following rules:
        <ul>
          <li>Every 4 years, one leap day is added (the 31<sup>st</sup> day of the Sixth Month in the Ancient Bulgarian Calendar). 
          See <a href="kalendar-en.php#godina">Structure of the year</a> and <a href="kalendar-en.php#4g">Four year period</a>.</li>
          <li>Every 420 years, 3 leap days are removed, specifically in the 60<sup>th</sup>, 180<sup>th</sup>, and 300<sup>th</sup> years. 
          See <a href="kalendar-en.php#60g">Star day</a> and <a href="kalendar-en.php#420g">Star week</a>.</li>
          <li>Every 1,680 years, one leap day is removed. See <a href="kalendar-en.php#1680g">Star month</a>.</li>
          <li>Every 2,160 years, one leap day is removed. See <a href="kalendar-en.php#20160g">Star year</a>.</li>
          <li>Every 80,640 years, one leap day is removed. See <a href="kalendar-en.php#80640g">Period of 4 star years</a>.</li>
          <li>Every 10,080,000 years, no leap day is removed. See <a href="kalendar-en.php#10080000g">Star Epoch</a>.</li>
        </ul>
        Let us calculate the average length of an Ancient Bulgarian year:
    <?php elseif ($lang == 'de') : ?>
        Sehen wir uns an, wie lang die durchschnittliche Jahresdauer im Altbulgarischen Kalender <a href="kalendar-de.php">bei dem auf 
          diese Weise erstellten Modell</a> ist.
        Für ihn gelten folgende Regeln:
        <ul>
          <li>Alle 4 Jahre wird ein Schalttag hinzugefügt (der 31.<sup>te</sup> Tag des sechsten Monats im Altbulgarischen Kalender). 
          Siehe <a href="kalendar-de.php#godina">Struktur des Jahres</a> und <a href="kalendar-de.php#4g">Vier Jahre Abschnitt (Vierjahreszeitraum)</a>.</li>
          <li>Alle 420 Jahre werden 3 Schalttage gestrichen, und zwar im 60.<sup>ten</sup>, 180.<sup>ten</sup> und 300.<sup>ten</sup> Jahr. 
          Siehe <a href="kalendar-de.php#60g">Sterntag</a> und <a href="kalendar-de.php#420g">Sternwoche</a>.</li>
          <li>Alle 1.680 Jahre wird ein Schalttag gestrichen. Siehe <a href="kalendar-de.php#1680g">Sternmonat</a>.</li>
          <li>Alle 2.160 Jahre wird ein Schalttag gestrichen. Siehe <a href="kalendar-de.php#20160g">Sternjahr</a>.</li>
          <li>Alle 80.640 Jahre wird ein Schalttag gestrichen. Siehe <a href="kalendar-de.php#80640g">Vier Sternjahre Abschnitt (Zeitraum von vier Sternenjahren)</a>.</li>
          <li>Alle 10.080.000 Jahre wird kein Schalttag gestrichen. Siehe <a href="kalendar-de.php#10080000g">Sternepoche (Sternenära)</a>.</li>
        </ul>
        Berechnen wir nun die durchschnittliche Länge eines altbulgarischen Jahres:
    <?php elseif ($lang == 'ru') : ?>
        Посмотрим, какова средняя продолжительность года в Древнеболгарском календаре 
        <a href="kalendar-ru.php">при построенной таким образом модели</a>.
        В нём действуют следующие правила:
        <ul>
          <li>Каждые 4 года добавляется один високосный день (31-й день шестого месяца по Древнеболгарскому календарю). 
            Смотрите <a href="kalendar-ru.php#godina">Структура года</a> и <a href="kalendar-ru.php#4g">Четырёхлетний период</a>.</li>
          <li>Каждые 420 лет исключаются 3 високосных дня — соответственно, в 60<sup>-ом</sup>, 180<sup>-ом</sup> и 300<sup>-ом</sup> годах. 
            Смотрите <a href="kalendar-ru.php#60g">Звёздный день</a> и <a href="kalendar-ru.php#420g">Звёздная неделя</a>.</li>
          <li>Каждые 1 680 лет исключается один високосный день. См. <a href="kalendar-ru.php#1680g">Звёздный месяц</a>.</li>
          <li>Каждые 2 160 лет исключается один високосный день. См. <a href="kalendar-ru.php#20160g">Звёздный год</a>.</li>
          <li>Каждые 80 640 лет исключается один високосный день. См. <a href="kalendar-ru.php#80640g">Период из четырёх звёздных лет</a>.</li>
          <li>Каждые 10 080 000 лет високосный день не исключается. См. <a href="kalendar-ru.php#10080000g">Звёздная эпоха</a>.</li>
        </ul>
        Рассчитаем среднюю продолжительность древнеболгарского года:
    <?php endif ?>

<br/><br/>
<div style="display: flex;">
  
  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  365 + &nbsp; &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 4</div>
  </div>


  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 3</div><br/>
    <div style="display: inline-block;"> 420</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 1680</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 20160</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 80640</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; + &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 10080000</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; &nbsp; =  
  </div>

</div><br/>
    <?php if ($lang == 'bg') : ?>
        Разлагаме знаменателите на прости множители
    <?php elseif ($lang == 'en') : ?>
        We factor the denominators into prime factors.
    <?php elseif ($lang == 'de') : ?>
        Wir zerlegen die Nenner in Primfaktoren.
    <?php elseif ($lang == 'ru') : ?>
        Разложим знаменатели на простые множители.
    <?php endif ?>

<div style="display: flex;">
  
  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  365 + &nbsp; &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 2<sup>2</sup></div>
  </div>


  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 3</div><br/>
    <div style="display: inline-block;"> 2<sup>2</sup>.3.5.7</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 2<sup>4</sup>.3.5.7</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 2<sup>6</sup>.3<sup>2</sup>.5.7</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 2<sup>8</sup>.3<sup>2</sup>.5.7</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; + &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 2<sup>8</sup>.3<sup>2</sup>.5<sup>4</sup>.7</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; &nbsp; =  
  </div>

</div><br/>
    <?php if ($lang == 'bg') : ?>
        Най-малкото общо кратно е  2<sup>8</sup>.3<sup>2</sup>.5<sup>4</sup>.7 = 10080000.<br/><br/>
        Привеждаме под общ занаменатал и получаваме:<br/><br/>
    <?php elseif ($lang == 'en') : ?>
        The least common multiple is 2<sup>8</sup>.3<sup>2</sup>.5<sup>4</sup>.7 = 10080000.<br/><br/>
        We bring the fractions to a common denominator and obtain:
    <?php elseif ($lang == 'de') : ?>
        Das kleinste gemeinsame Vielfache ist 2<sup>8</sup>.3<sup>2</sup>.5<sup>4</sup>.7 = 10080000.<br/><br/>
        Wir bringen die Brüche auf einen gemeinsamen Nenner und erhalten:
    <?php elseif ($lang == 'ru') : ?>
        Наименьшее общее кратное равно 2<sup>8</sup>.3<sup>2</sup>.5<sup>4</sup>.7 = 10080000.<br/><br/>
        Приводим дроби к общему знаменателю и получаем:
    <?php endif ?>


<div style="display: flex;">
  
  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  365 + &nbsp; &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1 . 2 520 000</div><br/>
    <div style="display: inline-block;"> 10080000</div>
  </div>


  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 3 . 24 000</div><br/>
    <div style="display: inline-block;"> 10080000</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1 . 6 000</div><br/>
    <div style="display: inline-block;"> 10080000</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1 . 500 </div><br/>
    <div style="display: inline-block;"> 10080000</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; - &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1 . 125 </div><br/>
    <div style="display: inline-block;"> 10080000</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; + &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 1</div><br/>
    <div style="display: inline-block;"> 10080000</div>
  </div>

  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  &nbsp; &nbsp; =  
  </div>

</div><br/>

което е 

<div style="display: flex;">
  
  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  365 + &nbsp; &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 2 441 376</div><br/>
    <div style="display: inline-block;"> 10080000</div>
  </div>

</div><br/>
    <?php if ($lang == 'bg') : ?>
        Делим числителя и знаменателя на 1 008 и получаваме:
    <?php elseif ($lang == 'en') : ?>
        We divide the numerator and denominator by 1,008 and obtain:
    <?php elseif ($lang == 'de') : ?>
        Wir teilen den Zähler und den Nenner durch 1.008 und erhalten:
    <?php elseif ($lang == 'ru') : ?>
        Делим числитель и знаменатель на 1 008 и получаем:
    <?php endif ?>


<div style="display: flex;">
  
  <div style="height: 2.5em; width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
  365 + &nbsp; &nbsp;
  </div>

  <div style="height: .5width: fit-content; border: 0px solid blue; display: grid; align-items: center;">
    <div style="border-bottom: 1px solid black; display: inline-block;"> 2 422</div><br/>
    <div style="display: inline-block;"> 10 000</div>
  </div>
</div><br/>

    <?php if ($lang == 'bg') : ?>
        Тук дробната част се равнява на точно <nobr>2 422</nobr> (две хиляди, четиристотин двайсет и две) десетохилядни, което като десетична дроб е 0,2422. 
        Така получаваме за средната продължителност на годината: 365,2422 дена. 
        Отклонението от тропическата година е нулево и никога не би се натрупало.
    <?php elseif ($lang == 'en') : ?>
        Here, the fractional part is exactly <nobr>2 422</nobr> (two thousand four hundred and twenty-two) ten-thousandths, which as a decimal fraction is 0,2422.
        Thus, we obtain the following average length of the year: 365,2422 days.
        The deviation from the tropical year is zero and would never accumulate.
    <?php elseif ($lang == 'de') : ?>
        Hier entspricht der Bruchteil genau <nobr>2 422</nobr> (zweitausendvierhundertzweiundzwanzig) Zehntausendsteln, was als Dezimalzahl 0,2422 ergibt.
        Damit erhalten wir für die durchschnittliche Länge des Jahres: 365,2422 Tage.
        Die Abweichung vom tropischen Jahr beträgt null und würde sich niemals ansammeln.
    <?php elseif ($lang == 'ru') : ?>
        Здесь дробная часть равна ровно <nobr>2 422</nobr> (двум тысячам четырёмстам двадцати двум) десятитысячным, что в виде десятичной дроби составляет 0,2422.
        Таким образом, получаем среднюю продолжительность года: 365,2422 дня.
        Отклонение от тропического года равно нулю и никогда не будет накапливаться.
    <?php endif ?>

<br/><br/>

<div style="border: 1px solid darkgray; border-radius: 1em; background-color: rgb(200,200,200, 0.5); padding: 1em;">
  <span style="font-size: small">
    <?php if ($lang == 'bg') : ?>
        В някои источници стойността, която се приема за тропическа година, не е 365,2422 денонощия, а 365,24219 денонощия. 
        Дори при такова приемане отклонението би било едва 0,00001 (една стохилядна от денонощието - 86 стотни от секундата) 
        и отклонение от един ден би се натрупало за <nobr>100 000</nobr> години, 
        което е точност поне 30 пъти по добра от григорианския календар. 
    <?php elseif ($lang == 'en') : ?>
        In some sources, the value accepted for the tropical year is not 365,2422 days, but 365,24219 days.
        Even with this value, the deviation would be only 0,00001 (one hundred-thousandth of a day — 86 hundredths of a second), 
        and a deviation of one day would accumulate over <nobr>100 000</nobr> years.
        This accuracy is at least 30 times greater than that of the Gregorian calendar.
    <?php elseif ($lang == 'de') : ?>
        In einigen Quellen wird für das tropische Jahr nicht der Wert von 365,2422 Tagen, sondern 365,24219 Tagen angenommen.
        Selbst bei diesem Wert würde die Abweichung lediglich 0,00001 betragen (ein Hunderttausendstel eines Tages – 86 Hundertstelsekunden), 
        und eine Abweichung von einem Tag würde sich erst im Laufe von <nobr>100 000</nobr> Jahren ansammeln.
        Diese Genauigkeit ist mindestens 30-mal höher als die des gregorianischen Kalenders.
    <?php elseif ($lang == 'ru') : ?>
        В некоторых источниках в качестве значения тропического года принимается не 365,2422 суток, а 365,24219 суток.
        Даже при таком значении отклонение составило бы всего 0,00001 (одна стотысячная суток — 86 сотых секунды), 
        а отклонение в одни сутки накопилось бы за <nobr>100 000</nobr> лет.
        Эта точность как минимум в 30 раз выше, чем у григорианского календаря.
    <?php endif ?>
</span>
</div>


<a name="obobshtenie"><h2><?php tr('Обобщение', 'Summary', 'Zusammenfassung', 'Обобщение');?></h2></a>

<table class="tochnosttbl" >
  <tr class="tochnosttblrow" style="border-left: 0px; border-top: 0px;">
    <td class="tochnosttblhdr" rowspan="2" style="border-top: 0px; border-left: 0px; border-top: 0px;">&nbsp;</th>
    <th class="tochnosttblhdr" rowspan="2"><?php tr('година в дни', 'year in days', 'Jahr in Tagen', 'год в днях');?></th>
    <th class="tochnosttblhdr" rowspan="2"><?php tr('отклонение в дни', 'deviation in days', 'Abweichung in Tagen', 'отклонение в днях');?></th>
    <th class="tochnosttblhdr" colspan="4"><?php tr('отклонение', 'deviation', 'Abweichung', 'отклонение');?></th>
    <th class="tochnosttblhdr" rowspan="2"><?php tr('натрупване на отклонение <br/>от един ден за (години)', 'Time to accumulate <br/>a one-day deviation (years)', 'Zeitraum bis zur Ansammlung <br/>einer Abweichung von einem Tag (Jahre)', 'Накопление отклонения <br/>в одни сутки за (лет)');?></th>
  </tr>
  <tr class="tochnosttblrow" style="border-left: 0px;">
    <th class="tochnosttblhdr"><?php tr('часове', 'hours', 'Stunden', 'часы');?></th>
    <th class="tochnosttblhdr"><?php tr('минути', 'minutes', 'Minuten', 'минуты');?></th>
    <th class="tochnosttblhdr"><?php tr('секунди', 'seconds', 'Sekunden', 'секунды');?></th>
    <th class="tochnosttblhdr"><?php tr('стотни', 'hundredths', 'Hundertstel', 'сотые');?></th>
  </tr>
  <tr class="tochnosttblrow">
    <th class="tochnosttblhdr" align="left"><?php tr('Тропична година', 'Tropical Year', 'Tropisches Jahr', 'Тропический год');?></th>
    <td class="tochnosttbldata">365,242 190 419</td>
    <td class="tochnosttbldata" align="center">-</td>
    <td class="tochnosttbldata" align="center">-</td>
    <td class="tochnosttbldata" align="center">-</td>
    <td class="tochnosttbldata" align="center">-</td>
    <td class="tochnosttbldata" align="center">-</td>
    <td class="tochnosttbldata" align="center">-</td>     
  </tr>
  <tr class="tochnosttblrow">
    <th class="tochnosttblhdr" align="left"><?php tr('Юлиански Календар', 'Julian Calendar', 'Julianischer Kalender', 'Юлианский календарь');?></th>
    <td class="tochnosttbldata">365,25</td>
    <td class="tochnosttbldata">0,007 809 581</td>
    <td class="tochnosttbldata" align="center">-</td>
    <td class="tochnosttbldata">11</td>
    <td class="tochnosttbldata">13</td>
    <td class="tochnosttbldata">92</td>
    <td class="tochnosttbldata" align="right">129 <?php tr('години', 'years', 'Jahre', 'лет');?></td>     
  </tr>
  <tr class="tochnosttblrow">
    <th class="tochnosttblhdr" align="left"><?php tr('Григориански Календар', 'Gregorian Calendar', 'Gregorianischer Kalender', 'Григорианский календарь');?></th>
    <td class="tochnosttbldata">365,2425</td>
    <td class="tochnosttbldata">0,000 309 581</td>
    <td class="tochnosttbldata" align="center">-</td>
    <td class="tochnosttbldata" align="center">-</td>
    <td class="tochnosttbldata">~25</td>
    <td class="tochnosttbldata">~92</td>
    <td class="tochnosttbldata" align="right">3 334 <?php tr('години', 'years', 'Jahre', 'года');?></td>     
  </tr>
  <tr class="tochnosttblrow">
    <th class="tochnosttblhdr" align="left"><?php tr('Древен Български Календар', 'Ancient Bulgarian Calendar', 'Altbulgarischer Kalender', 'Древнеболгарский календарь');?></th>
    <td class="tochnosttbldata">365,2422</td>
    <td class="tochnosttbldata">~0</td>
    <td class="tochnosttbldata" align="center">~0</td>
    <td class="tochnosttbldata" align="center">~0</td>
    <td class="tochnosttbldata" align="center">~0</td>
    <td class="tochnosttbldata" align="center">~0</td>
    <td class="tochnosttbldata" align="center">-</td>     
  </tr>
</table>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
<br/>
</body>
</html>
