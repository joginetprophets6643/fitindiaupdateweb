 @extends('layouts.app')

@section('title', 'Namo Fit India Cycling Club')
@section('content')
 <div class="namo py-3 mt-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col my-1">
                    <h1 class="mb-0">Namo Fit India Cycling Club</h1>
                </div>
                <div class="col-auto my-1">
                    <a href="#" class="me-2 text-dark h-t-r">How To Register</a>
                    <button class="register-btn">Register</button>
                </div>
            </div>
            <div class="row">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">BACKGROUND</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">NAMO FIT INDIA CYCLING CLUB - PARAMETERS</button>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <div class="row mt-4">
                        <div class="col-md-6 col-12 my-1">
                            <ol type="1">
                                <li class="mb-3">Cycling is one of the simplest and most effective ways to integrate fitness into your daily routine. It helps build holistic strength by engaging every part of the body, while also boosting stamina and reducing stress. This aligns perfectly with the message from our Hon'ble Prime Minister, "Fitness ki dose, aadha ghanta roz," advocating for at least 30 minutes of exercise daily. Cycling is also an ecofriendly and sustainable mode of transport which is in line with the objective of Mission LiFE (Lifestyle for Environment- under the Ministry of Environment) </li>
                                <li class="mb-3">In its endeavour to promote cycling as an economical and sustainable mode of transport, the Fit India Mission invites cycling clubs across the country to register on the Fit India portal. These clubs will be encouraged to foster and strengthen the cycling community nationwide.</li>
                                <li class="mb-3">The administrator/ Head of cycling club or groups shall make an endeavour to ensure a minimum participation of 50 members. This will help in creating a vibrant and supportive community, where members can connect, share experiences, and participate in group activities that promote cycling as a way of life.</li>
                                <li class="mb-3"> The Namo Fit India Cycling Club will be as an ambassador for fitness, representing the mission’s vision and inspiring others to join the movement for a healthier, more active India.</li>
                            </ol>
                        </div>
                        <div class="col-md-6 col-12 my-1">
                            <img src="#" class="img-fluid" alt="">
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                      <div class="row mt-4">
                        <div class="col-md-12 col-12 my-1">
                            <ol type="1">
                                <li class="mb-3">The FIT INDIA MOVEMENT was launched by the Hon'ble Prime Minister on 29th August 2019 with the goal of making physical fitness a way of life. His message of "Fitness ki dose, aadha ghanta roz," has motivated citizens to adapt a healthy and fit lifestyle for building a Fitter India. The movement aims to bring about a behavioural shift- from a sedentary to a physically active lifestyle. Fit India will succeed in building a Viksit Bharat and become a people's movement for which the citizens must become the catalysts and motivators in this transformation.</li>
                                <li class="mb-3"> The Fit India Mission seeks registration of Namo Fit India Youth Club to motivate individuals to become part of the FIT INDIA MOVEMENT by incorporating at least 45-60 minutes of physical activity into their daily routines. Both individuals and Youth Clubs can undertake various initiatives to promote their own health and well-being, as well as that of their fellow citizens. </li>
                                <li class="mb-3">The Namo Fit India Youth club can be established in a region specific and activity specific manner. For instance, a Yoga Youth Club in Varanasi can be named Namo Fit India Yoga Club, Varanasi. These clubs shall play a pivotal role in promoting physical fitness across diverse communities. </li>
                                <li class="mb-3">The administrator(s) of the Namo Fit India Youth Club shall make an endeavour to encourage and ensure a minimum participation of 50 members to build a vibrant, supportive community. This approach promotes fitness as a way of life, enhancing individual health and contributing to the broader FIT INDIA MOVEMENT. </li>
                                <li class="mb-3">The Namo Fit India Youth Clubs are aimed to become the ambassadors of fitness, encouraging the spirit of voluntarism with an aim of building a Viksit Bharat and also representing the mission’s vision for a healthier, more active India.</li>
                                </ol>
                        </div>
                      
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
    @endsection