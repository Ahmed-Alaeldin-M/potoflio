<div class="more_skills" id="more_skills">
    <h1 class="skills-main-title">Skills</h1>
    {{-- Web Development Skills --}}
    <div class="skills">
        @php
            $skills = [ 'HTML', 'CSS','PHP', 'Laravel', 'JavaScript', 'Flutter'];
        @endphp
        <h1 class="title">Web/Apps Development</h1>
        <ul class="list_of_skills">
            @foreach($skills as $skill)
                <li><i class="fi fi-sr-badge-check" id="vericon"></i>{{ $skill }}</li>
            @endforeach
        </ul>
    </div>

    {{-- Tech Skills --}}
    <div class="skills">
        @php
            $skills = ['Python', 'C++', 'Java', 'C#','Dart'];
        @endphp
        <h1 class="title">Tech</h1>
        <ul class="list_of_skills">
            @foreach($skills as $skill)
                <li><i class="fi fi-sr-badge-check" id="vericon"></i>{{ $skill }}</li>
            @endforeach
        </ul>
    </div>
    <div class="skills">
        @php
            $skills = ['Pytorch', 'TensorFlow','CV', 'NLP'];
        @endphp
        <h1 class="title">AI</h1>
        <ul class="list_of_skills">
            @foreach($skills as $skill)
                <li><i class="fi fi-sr-badge-check" id="vericon"></i>{{ $skill }}</li>
            @endforeach
        </ul>
    </div>
</div>
