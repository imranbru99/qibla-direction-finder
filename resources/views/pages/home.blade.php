@extends('layouts.app')

@section('title', 'Qiblaline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Qiblaline</h1>
        <p>Qiblaline saves a place you pray, the compass bearing toward the Kaaba, and the method that produced that bearing.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Qibla</a></div>
        <ul><li><strong>Place</strong> — recorded on each qibla row.</li><li><strong>Bearing</strong> — recorded on each qibla row.</li><li><strong>Checked</strong> — recorded on each qibla row.</li><li><strong>Method</strong> — recorded on each qibla row.</li><li><strong>Confirmed in the room</strong> — recorded on each qibla row.</li><li><strong>City</strong> — recorded on each qibla row.</li><li><strong>How you checked</strong> — recorded on each qibla row.</li></ul>
    </div>
</section>
@endsection
