@props([
    'activeTab' => 'today',
    'tabs' => [
        ['id' => 'yesterday', 'label' => 'Yesterday'],
        ['id' => 'today', 'label' => 'Today'],
        ['id' => 'tomorrow', 'label' => 'Tomorrow'],
    ]
])

@php
    // Define match data (in a real app, this would come from database/controller)
    $matchData = [
        'yesterday' => [
            ['time' => '15:00', 'fixture' => 'Manchester United vs Arsenal', 'tip' => 'GG', 'odds' => '1.65'],
            ['time' => '17:30', 'fixture' => 'Liverpool vs Chelsea', 'tip' => 'Over 2.5', 'odds' => '1.72'],
            ['time' => '20:00', 'fixture' => 'Barcelona vs Real Madrid', 'tip' => '1X', 'odds' => '1.45'],
        ],
        'today' => [
            ['time' => '14:00', 'fixture' => 'Kocaelispor vs Fenerbahce', 'tip' => '2', 'odds' => '1.35'],
            ['time' => '16:00', 'fixture' => 'Sunderland vs Burnley', 'tip' => '1', 'odds' => '2.10'],
            ['time' => '18:30', 'fixture' => 'AC Milan vs Inter Milan', 'tip' => 'GG', 'odds' => '1.55'],
            ['time' => '20:45', 'fixture' => 'PSG vs Lyon', 'tip' => 'Over 2.5', 'odds' => '1.60'],
            ['time' => '21:00', 'fixture' => 'Bayern Munich vs Dortmund', 'tip' => '1', 'odds' => '1.70'],
        ],
        'tomorrow' => [
            ['time' => '15:00', 'fixture' => 'Tottenham vs Newcastle', 'tip' => '1X', 'odds' => '1.40'],
            ['time' => '17:30', 'fixture' => 'Juventus vs Napoli', 'tip' => 'Under 3.5', 'odds' => '1.35'],
            ['time' => '20:00', 'fixture' => 'Atletico Madrid vs Sevilla', 'tip' => '1', 'odds' => '1.85'],
        ],
    ];
    
    $currentMatches = $matchData[$activeTab] ?? [];
@endphp

<section class="py-8" aria-labelledby="free-tips-heading">
    <div class="container mx-auto px-4 md:px-0.5">
        <article class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 md:p-8 shadow-sm">
            <h2 id="free-tips-heading" class="text-2xl md:text-3xl font-bold text-center mb-8 text-gray-900 dark:text-white">
                Free Guaranteed Tips
            </h2>
            
            <!-- Tab Navigation -->
            <nav aria-label="Tips date selection">
                <ul class="flex justify-center gap-2 mb-8" role="tablist">
                    @foreach($tabs as $tab)
                        <li key="{{ $tab['id'] }}" role="presentation">
                            <a
                                href="{{ url()->current() }}?tab={{ $tab['id'] }}"
                                role="tab"
                                aria-selected="{{ $activeTab === $tab['id'] ? 'true' : 'false' }}"
                                aria-controls="panel-{{ $tab['id'] }}"
                                id="tab-{{ $tab['id'] }}"
                                class="inline-block px-6 py-2 rounded-full font-medium transition-all duration-200 {{ $activeTab === $tab['id'] 
                                    ? 'bg-blue-600 text-white shadow-sm' 
                                    : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}"
                            >
                                {{ $tab['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <!-- Content Panel with Match Table -->
            <div 
                role="tabpanel" 
                id="panel-{{ $activeTab }}"
                aria-labelledby="tab-{{ $activeTab }}"
            >
                @if(count($currentMatches) > 0)
                    <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" aria-label="{{ ucfirst($activeTab) }} matches">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Time
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Fixture
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Tip
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Odds
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($currentMatches as $index => $match)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <time class="text-sm text-gray-500 dark:text-gray-400">{{ $match['time'] }}</time>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <strong class="text-gray-900 dark:text-white font-medium">{{ $match['fixture'] }}</strong>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                {{ $match['tip'] }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-green-600 dark:text-green-400 font-semibold">{{ $match['odds'] }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500 dark:text-gray-400">
                            Tips not available, check back later.
                        </p>
                    </div>
                @endif
            </div>
        </article>
    </div>
</section>