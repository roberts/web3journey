<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anima App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            content: [],
            theme: {
                extend: {
                    fontFamily: {
                        apple_system: [
                            '-apple-system',
                            'BlinkMacSystemFont',
                            'Segoe UI',
                            'Noto Sans',
                            'Helvetica',
                            'Arial',
                            'sans-serif',
                            'Apple Color Emoji',
                            'Segoe UI Emoji'
                        ],
                        mona_sans: [
                            'Mona Sans',
                            'Mona Sans Header Fallback',
                            '-apple-system',
                            'BlinkMacSystemFont',
                            'Segoe UI',
                            'Helvetica',
                            'Arial',
                            'sans-serif',
                            'Apple Color Emoji',
                            'Segoe UI Emoji',
                            'Segoe UI Symbol'
                        ],
                        ui_monospace: [
                            'ui-monospace',
                            'SFMono-Regular',
                            'SF Mono',
                            'Menlo',
                            'Consolas',
                            'Liberation Mono',
                            'monospace'
                        ],
                        blimone: [
                            'Blimone',
                            'Hubot Sans',
                            'Mona Sans',
                            '-apple-system',
                            'BlinkMacSystemFont',
                            'Segoe UI',
                            'Helvetica',
                            'Arial',
                            'sans-serif',
                            'Apple Color Emoji',
                            'Segoe UI Emoji',
                            'Segoe UI Symbol'
                        ],
                        hubot_sans: [
                            'Hubot Sans',
                            'Mona Sans',
                            '-apple-system',
                            'BlinkMacSystemFont',
                            'Segoe UI',
                            'Helvetica',
                            'Arial',
                            'sans-serif',
                            'Apple Color Emoji',
                            'Segoe UI Emoji',
                            'Segoe UI Symbol'
                        ]
                    }
                }
            }
        };
    </script>

    <style>
        @font-face {
            font-family: 'Mona Sans';
            src: url('https://github.githubassets.com/assets/mona-sans-d1bf285e9b9b.woff2') format("woff2");
            font-weight: 200 900;
            font-style: normal;
        }
    </style>

    <style>
        @font-face {
            font-family: 'Hubot Sans';
            src: url('https://github.githubassets.com/assets/hubot-sans-597e45ee1797.woff2') format("woff2");
            font-weight: 200 900;
            font-style: normal;
        }
    </style>

    <style>
        @font-face {
            /* This font could not be included automatically because of legal reasons. Please add it manually or switch to another font */
            font-family: 'Blimone';
            font-weight: 600;
            font-style: normal;
        }
    </style>
</head>

<body class="text-neutral-800 text-sm not-italic normal-nums font-normal accent-auto bg-white box-border block tracking-[normal] leading-[21px] list-outside list-disc break-words text-start indent-[0px] normal-case visible border-separate font-apple_system">
    <div class="box-border isolate break-words">
        <div class="relative box-border break-words"><react-partial class="box-border block break-words">
                <div class="box-border break-words">
                    <div class="box-border hidden break-words"></div>
                </div>
            </react-partial>
            <active-global-banners class="box-border block break-words"></active-global-banners>
            <header role="banner" class="absolute text-white text-base bg-[linear-gradient(0deg,rgba(0,0,0,0)_0px,rgba(0,0,0,0.7)_100%)] box-border leading-6 break-words z-[1] py-4 inset-x-0">
                <h2 class="absolute text-2xl font-semibold box-border h-px leading-9 w-px overflow-hidden">Navigation Menu</h2>
                <button type="button" aria-label="Toggle navigation" class="fixed text-black bg-slate-300/40 block h-full opacity-0 break-words text-center invisible w-full left-0 top-0 md:bg-zinc-100 md:hidden md:opacity-100 md:visible"><span class="box-border hidden break-words invisible md:visible">Toggle navigation</span>
                </button>
                <div class="relative items-center box-border flex flex-col h-full break-words z-[1] px-4 md:flex-row md:px-8">
                    <div class="items-center box-border flex justify-between break-words w-full md:w-auto">
                        <div class="box-border basis-[0%] grow break-words"><button aria-label="Toggle navigation" type="button" class="relative font-medium items-center bg-transparent gap-x-1 inline-block fill-blue-600 justify-between min-w-fit break-words gap-y-1 text-center p-1 rounded-md md:hidden"><span class="content-center items-center box-border grid fill-blue-600 grow shrink-0 [grid-template-areas:'leadingVisual_text_trailingVisual'] grid-cols-[min-content_minmax(0px,auto)_min-content] justify-center break-words"><span class="box-border block fill-blue-600 col-end-[text] col-start-[text] row-end-[text] row-start-[text] leading-[22.856px] min-h-[auto] min-w-[auto] break-words md:min-h-0 md:min-w-0">
                                        <div class="box-border fill-blue-600 h-0 break-words origin-[100%_100%] w-[22px] border my-1 rounded-md border-solid border-white"></div>
                                        <div class="box-border fill-blue-600 h-0 break-words w-[22px] border my-1 rounded-md border-solid border-white"></div>
                                        <div class="box-border fill-blue-600 h-0 break-words origin-[100%_0%] w-[22px] border my-1 rounded-md border-solid border-white"></div>
                                    </span>
                                </span>
                            </button>
                        </div>
                        <a href="/" aria-label="Homepage" class="box-border block order-2 break-words mr-0 md:mr-4"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-1.svg" alt="Icon" class="box-border inline-block h-8 align-text-bottom w-8" />
                        </a>
                        <div class="box-border gap-x-2 flex basis-[0%] grow justify-end min-h-[auto] min-w-[auto] order-2 break-words gap-y-2 text-right md:hidden md:min-h-0 md:min-w-0"><a href="/login?return_to=https%3A%2F%2Fgithub.com%2Freadme%2Ffeatured%2Flaravel-community" class="text-sm font-medium items-center box-border flex h-8 justify-center leading-[14px] min-h-[auto] min-w-[auto] break-words text-nowrap border border-gray-300 px-3 py-1 rounded-md border-solid md:font-normal md:inline-flex md:min-h-0 md:min-w-0">
                                Sign in
                            </a>
                        </div>
                    </div>
                    <div class="absolute box-border flex flex-col grow h-full max-h-full min-h-0 min-w-0 opacity-0 break-words -translate-x-3 origin-[50%_0%] invisible w-full z-[100] pt-[68px] top-0 md:relative md:h-auto md:min-h-[auto] md:min-w-[auto] md:opacity-100 md:transform-none md:origin-[50%_50%] md:visible md:w-auto md:pt-0">
                        <div class="self-start bg-white shadow-[rgba(209,217,224,0.5)_0px_0px_0px_1px,rgba(37,41,46,0.04)_0px_6px_12px_-3px,rgba(37,41,46,0.12)_0px_6px_18px_0px] box-border flex flex-col grow h-full break-words invisible w-full overflow-auto pt-5 pb-9 px-7 rounded-t-xl md:bg-transparent md:shadow-none md:flex-row md:visible md:overflow-visible md:p-0 md:rounded-t-none">
                            <nav aria-label="Global" class="box-border break-words invisible mb-auto md:visible md:mb-0">
                                <ul class="box-border block list-none break-words invisible pl-0 md:flex md:visible">
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><button type="button" class="text-neutral-800 text-xl font-semibold items-center bg-transparent flex justify-between leading-[30px] min-h-0 min-w-0 break-words text-center text-nowrap invisible w-full px-0 py-3 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:w-auto md:p-2">
                                            Product
                                            <img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-2.svg" alt="Icon" class="text-neutral-800 text-xl font-semibold box-border h-4 leading-[30px] opacity-50 text-nowrap -rotate-90 align-text-bottom invisible w-4 ml-1 scale-[1.2] md:text-white md:text-base md:font-normal md:leading-6 md:transform-none md:visible" />
                                        </button>
                                    </li>
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><button type="button" class="text-neutral-800 text-xl font-semibold items-center bg-transparent flex justify-between leading-[30px] min-h-0 min-w-0 break-words text-center text-nowrap invisible w-full px-0 py-3 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:w-auto md:p-2">
                                            Solutions
                                            <img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-2.svg" alt="Icon" class="text-neutral-800 text-xl font-semibold box-border h-4 leading-[30px] opacity-50 text-nowrap -rotate-90 align-text-bottom invisible w-4 ml-1 scale-[1.2] md:text-white md:text-base md:font-normal md:leading-6 md:transform-none md:visible" />
                                        </button>
                                    </li>
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><button type="button" class="text-neutral-800 text-xl font-semibold items-center bg-transparent flex justify-between leading-[30px] min-h-0 min-w-0 break-words text-center text-nowrap invisible w-full px-0 py-3 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:w-auto md:p-2">
                                            Resources
                                            <img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-2.svg" alt="Icon" class="text-neutral-800 text-xl font-semibold box-border h-4 leading-[30px] opacity-50 text-nowrap -rotate-90 align-text-bottom invisible w-4 ml-1 scale-[1.2] md:text-white md:text-base md:font-normal md:leading-6 md:transform-none md:visible" />
                                        </button>
                                    </li>
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><button type="button" class="text-neutral-800 text-xl font-semibold items-center bg-transparent flex justify-between leading-[30px] min-h-0 min-w-0 break-words text-center text-nowrap invisible w-full px-0 py-3 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:w-auto md:p-2">
                                            Open Source
                                            <img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-2.svg" alt="Icon" class="text-neutral-800 text-xl font-semibold box-border h-4 leading-[30px] opacity-50 text-nowrap -rotate-90 align-text-bottom invisible w-4 ml-1 scale-[1.2] md:text-white md:text-base md:font-normal md:leading-6 md:transform-none md:visible" />
                                        </button>
                                    </li>
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><button type="button" class="text-neutral-800 text-xl font-semibold items-center bg-transparent flex justify-between leading-[30px] min-h-0 min-w-0 break-words text-center text-nowrap invisible w-full px-0 py-3 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:w-auto md:p-2">
                                            Enterprise
                                            <img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-2.svg" alt="Icon" class="text-neutral-800 text-xl font-semibold box-border h-4 leading-[30px] opacity-50 text-nowrap -rotate-90 align-text-bottom invisible w-4 ml-1 scale-[1.2] md:text-white md:text-base md:font-normal md:leading-6 md:transform-none md:visible" />
                                        </button>
                                    </li>
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><a href="https://github.com/pricing" class="text-neutral-800 text-xl font-semibold box-border block leading-[30px] min-h-0 min-w-0 break-words text-nowrap invisible px-0 py-4 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:p-2">Pricing</a>
                                    </li>
                                </ul>
                            </nav>
                            <div class="[align-items:normal] box-border flex flex-col justify-end break-words text-center invisible w-full ml-0 mt-4 md:items-center md:flex-row md:text-left md:visible md:ml-4 md:mt-0"><qbsearch-input class="box-border block max-w-none break-words text-center invisible w-full md:max-w-xs md:text-left md:visible md:w-8">
                                    <div class="relative items-center bg-gray-50 box-border flex h-10 break-words text-center invisible border border-gray-300/70 mb-4 rounded-md border-solid md:static md:bg-gray-700/80 md:h-8 md:text-left md:visible md:border-slate-500 md:mb-0"><button type="button" aria-label="Search or jump to…" placeholder="Search or jump to..." class="text-gray-600 text-sm items-center self-stretch bg-transparent flex basis-[0%] grow leading-5 break-words text-left text-nowrap align-middle invisible w-full overflow-hidden pl-2 pr-0 py-0 rounded-md md:text-white/80 md:visible md:pl-[7px]">
                                            <div class="text-gray-600 box-border break-words text-nowrap invisible mr-2 md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-16.svg" alt="Icon" class="box-border h-4 text-nowrap align-text-bottom invisible w-4 md:visible" />
                                            </div>
                                            <span class="text-gray-600 box-border block basis-[0%] grow min-h-[auto] min-w-[auto] break-words text-ellipsis text-nowrap invisible w-full overflow-hidden mr-auto pt-0.5 md:text-white/80 md:hidden md:min-h-0 md:min-w-0 md:visible">Search or jump to...</span>
                                            <div class="text-gray-600 box-border flex min-h-[auto] min-w-[auto] break-words text-nowrap invisible ml-2 md:text-white/80 md:hidden md:min-h-0 md:min-w-0 md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-17.svg" alt="Icon" class="text-gray-600 box-border h-5 text-nowrap invisible w-[22px] mr-1 md:text-white/80 md:visible" />
                                            </div>
                                        </button>
                                        <input type="hidden" name="type" class="text-black bg-transparent box-border hidden break-words invisible p-0 md:visible" />
                                        <div class="box-border hidden break-words text-center invisible md:text-left md:visible"><modal-dialog role="dialog" class="text-neutral-800 bg-white box-border flex flex-col h-0 max-h-0 max-w-0 break-words text-center invisible w-0 m-auto rounded-xl inset-0 md:text-left md:visible">
                                                <h1 class="absolute text-[32px] font-semibold box-border h-px leading-[48px] text-center invisible w-px overflow-hidden md:text-left md:visible">Search code, repositories, users, issues, pull requests...</h1>
                                                <div class="text-sm box-border grow leading-[21px] break-words text-center invisible overflow-auto md:text-left md:visible">
                                                    <div class="box-border break-words text-center invisible md:text-left md:visible">
                                                        <div class="fixed bg-white shadow-[rgb(209,217,224)_0px_0px_0px_1px,rgba(37,41,46,0.24)_0px_40px_80px_0px] box-border hidden flex-col max-h-[800px] break-words text-center invisible w-[calc(100%_-_32px)] z-[35] border border-gray-300 overflow-hidden pt-3 rounded-xl border-solid left-4 top-4 md:absolute md:text-left md:visible md:w-[calc(100%_-_48px)] md:left-0 md:-top-2.5">
                                                            <form class="box-border break-words text-center invisible md:text-left md:visible"><query-builder class="box-border block break-words text-center invisible md:text-left md:visible">
                                                                    <div class="box-border gap-x-1 flex flex-col break-words gap-y-1 text-center invisible md:text-left md:visible"><label class="absolute font-semibold box-border block h-px leading-[19.999px] text-center invisible w-px overflow-hidden md:text-left md:visible">
                                                                            Search
                                                                        </label>
                                                                        <div class="items-center bg-white box-border gap-x-1 flex max-w-full min-h-8 break-words gap-y-1 text-center align-middle invisible border border-gray-300 mx-3 rounded-md border-solid md:text-left md:visible"><span class="text-gray-600 box-border block break-words text-center invisible ml-2 mr-1 my-1 md:text-left md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-18.svg" alt="Icon" class="box-border inline-block h-4 text-center align-text-bottom invisible w-4 md:text-left md:visible" />
                                                                            </span>
                                                                            <div class="relative items-center self-stretch box-border flex basis-[0%] grow break-words overflow-x-auto overflow-y-hidden text-center invisible md:text-left md:visible">
                                                                                <div class="absolute text-base box-border flex basis-[0%] grow leading-6 break-words text-center text-nowrap invisible md:text-sm md:leading-[21px] md:text-left md:visible"></div>
                                                                                <div class="self-stretch box-border break-words text-center invisible w-full md:text-left md:visible"><input name="query-builder-test" value="" type="text" role="combobox" class="relative text-transparent text-base bg-transparent shadow-[rgba(31,35,40,0.04)_0px_1px_0px_0px_inset] box-border caret-neutral-800 flex h-8 leading-[22.856px] min-w-full break-words invisible w-[300px] p-0 rounded-md md:text-sm md:leading-[19.999px] md:visible" />
                                                                                </div>
                                                                            </div>
                                                                            <span class="absolute box-border block h-px text-center invisible w-px overflow-hidden md:text-left md:visible">Clear</span>
                                                                            <button role="button" type="button" class="relative text-gray-600 font-medium content-center items-center bg-transparent gap-x-1 hidden h-8 justify-center min-w-max break-words gap-y-1 text-center invisible w-8 border mr-1 px-2 py-0 rounded-[3px] border-solid border-transparent md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-19.svg" alt="Icon" class="box-border flex h-4 align-text-bottom invisible w-4 md:visible" />
                                                                            </button>
                                                                        </div>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <template class="box-border break-words text-center invisible md:text-left md:visible"></template>
                                                                        <div class="relative box-border break-words text-center invisible md:text-left md:visible">
                                                                            <ul role="listbox" aria-label="Suggestions" class="box-border list-none max-h-[600px] break-words overflow-x-hidden overflow-y-auto text-center invisible pl-0 py-2 md:text-left md:visible">
                                                                                <li role="presentation" class="text-gray-600 text-xs font-semibold box-border flex flex-col leading-[19.9992px] break-words text-center invisible md:text-left md:visible">
                                                                                    <h3 role="presentation" class="self-start box-border break-words text-left invisible ml-2 p-2 md:visible">Explore</h3>
                                                                                    <ul role="presentation" class="box-border list-[circle] break-words text-center invisible pl-0 md:text-left md:visible">
                                                                                        <li role="option" aria-label="Enterprise, jump to this explore page" class="relative bg-transparent box-border list-none break-words text-center invisible mx-2 rounded-md md:text-left md:visible"><a href="/enterprise?ref_loc=search" class="relative items-start box-border grid [grid-template-areas:'leadingVisual_label_trailingLabel'] grid-cols-[max-content_minmax(0px,auto)_max-content] grid-rows-[min-content] break-words text-left invisible w-full px-2 py-1.5 rounded-md md:visible"><span class="items-center box-border flex fill-gray-600 col-end-[leadingVisual] col-start-[leadingVisual] row-end-[leadingVisual] row-start-[leadingVisual] min-h-5 break-words invisible mr-2 md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-20.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                                                                </span>
                                                                                                <span class="box-border gap-x-1 flex flex-col col-end-[label] col-start-[label] row-end-[label] row-start-[label] break-words gap-y-1 invisible mr-2 md:visible"><span class="relative text-neutral-800 text-sm font-normal box-border block col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-[19.999px] break-words invisible md:visible"><span class="box-border break-words invisible md:visible">Enterprise</span>
                                                                                                    </span>
                                                                                                </span>
                                                                                                <span class="text-sm font-normal box-border block col-end-[trailingLabel] col-start-[trailingLabel] row-end-[trailingLabel] row-start-[trailingLabel] leading-[23.3324px] break-words invisible md:visible">Learn More</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li role="option" aria-label="Security, jump to this explore page" class="relative bg-transparent box-border list-none break-words text-center invisible mx-2 rounded-md md:text-left md:visible"><a href="/security?ref_loc=search" class="relative items-start box-border grid [grid-template-areas:'leadingVisual_label_trailingLabel'] grid-cols-[max-content_minmax(0px,auto)_max-content] grid-rows-[min-content] break-words text-left invisible w-full px-2 py-1.5 rounded-md md:visible"><span class="items-center box-border flex fill-gray-600 col-end-[leadingVisual] col-start-[leadingVisual] row-end-[leadingVisual] row-start-[leadingVisual] min-h-5 break-words invisible mr-2 md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-21.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                                                                </span>
                                                                                                <span class="box-border gap-x-1 flex flex-col col-end-[label] col-start-[label] row-end-[label] row-start-[label] break-words gap-y-1 invisible mr-2 md:visible"><span class="relative text-neutral-800 text-sm font-normal box-border block col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-[19.999px] break-words invisible md:visible"><span class="box-border break-words invisible md:visible">Security</span>
                                                                                                    </span>
                                                                                                </span>
                                                                                                <span class="text-sm font-normal box-border block col-end-[trailingLabel] col-start-[trailingLabel] row-end-[trailingLabel] row-start-[trailingLabel] leading-[23.3324px] break-words invisible md:visible">Learn More</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li role="option" aria-label="Copilot, jump to this explore page" class="relative bg-transparent box-border list-none break-words text-center invisible mx-2 rounded-md md:text-left md:visible"><a href="/features/copilot?ref_loc=search" class="relative items-start box-border grid [grid-template-areas:'leadingVisual_label_trailingLabel'] grid-cols-[max-content_minmax(0px,auto)_max-content] grid-rows-[min-content] break-words text-left invisible w-full px-2 py-1.5 rounded-md md:visible"><span class="items-center box-border flex fill-gray-600 col-end-[leadingVisual] col-start-[leadingVisual] row-end-[leadingVisual] row-start-[leadingVisual] min-h-5 break-words invisible mr-2 md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-22.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                                                                </span>
                                                                                                <span class="box-border gap-x-1 flex flex-col col-end-[label] col-start-[label] row-end-[label] row-start-[label] break-words gap-y-1 invisible mr-2 md:visible"><span class="relative text-neutral-800 text-sm font-normal box-border block col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-[19.999px] break-words invisible md:visible"><span class="box-border break-words invisible md:visible">Copilot</span>
                                                                                                    </span>
                                                                                                </span>
                                                                                                <span class="text-sm font-normal box-border block col-end-[trailingLabel] col-start-[trailingLabel] row-end-[trailingLabel] row-start-[trailingLabel] leading-[23.3324px] break-words invisible md:visible">Learn More</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li role="option" aria-label="Pricing, jump to this explore page" class="relative bg-transparent box-border list-none break-words text-center invisible mx-2 rounded-md md:text-left md:visible"><a href="/pricing?ref_loc=search" class="relative items-start box-border grid [grid-template-areas:'leadingVisual_label_trailingLabel'] grid-cols-[max-content_minmax(0px,auto)_max-content] grid-rows-[min-content] break-words text-left invisible w-full px-2 py-1.5 rounded-md md:visible"><span class="items-center box-border flex fill-gray-600 col-end-[leadingVisual] col-start-[leadingVisual] row-end-[leadingVisual] row-start-[leadingVisual] min-h-5 break-words invisible mr-2 md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-23.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                                                                </span>
                                                                                                <span class="box-border gap-x-1 flex flex-col col-end-[label] col-start-[label] row-end-[label] row-start-[label] break-words gap-y-1 invisible mr-2 md:visible"><span class="relative text-neutral-800 text-sm font-normal box-border block col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-[19.999px] break-words invisible md:visible"><span class="box-border break-words invisible md:visible">Pricing</span>
                                                                                                    </span>
                                                                                                </span>
                                                                                                <span class="text-sm font-normal box-border block col-end-[trailingLabel] col-start-[trailingLabel] row-end-[trailingLabel] row-start-[trailingLabel] leading-[23.3324px] break-words invisible md:visible">Learn More</span>
                                                                                            </a>
                                                                                        </li>
                                                                                    </ul>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                        <div class="text-red-600 text-xs font-semibold items-start box-border gap-x-1 hidden fill-red-600 leading-[15.9996px] break-words gap-y-1 text-center invisible md:text-left md:visible"><span class="items-center box-border flex fill-red-600 min-h-4 break-words text-center invisible md:text-left md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-24.svg" alt="Icon" class="box-border h-3 text-center align-text-bottom invisible w-3 md:text-left md:visible" />
                                                                            </span>
                                                                            <span class="box-border fill-red-600 break-words text-center invisible md:text-left md:visible"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="absolute box-border h-px text-center invisible w-px overflow-hidden md:text-left md:visible">4 suggestions.</div>
                                                                </query-builder>
                                                            </form>
                                                            <div class="text-gray-600 text-xs bg-white border-b-gray-600 border-l-gray-600 border-r-gray-600 border-t-gray-300/70 box-border flex leading-[18px] break-words text-center invisible px-4 py-3 border-t md:text-left md:visible"><a href="https://docs.github.com/search-github/github-code-search/understanding-github-code-search-syntax" class="text-blue-600 box-border block break-words text-center invisible ml-2 md:text-left md:visible">Search syntax tips</a>
                                                                <div class="box-border flex basis-[0%] grow break-words text-center invisible md:text-left md:visible"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </modal-dialog>
                                        </div>
                                    </div>
                                    <div class="fixed bg-slate-300/40 box-border hidden h-[1000px] break-words text-center invisible w-screen z-[32] ml-0 mt-0 inset-0 md:h-[1200px] md:text-left md:visible md:w-[1536px] md:-ml-20 md:-mt-4"></div>
                                    <div class="text-neutral-800 box-border break-words text-center invisible md:text-left md:visible"><dialog-helper class="box-border break-words text-center invisible md:text-left md:visible">
                                            <dialog class="box-border flex-col h-0 max-h-0 max-w-0 break-words text-center invisible w-0 m-auto p-0 rounded-xl inset-y-0 md:text-left md:visible">
                                                <div class="box-border flex flex-col break-words text-center invisible z-[1] md:text-left md:visible">
                                                    <div class="items-start box-border gap-x-2 flex break-words gap-y-2 text-center invisible pt-2 px-2 md:text-left md:visible">
                                                        <div class="box-border gap-x-1 flex flex-col grow break-words gap-y-1 text-center invisible pl-2 py-1.5 md:text-left md:visible">
                                                            <h1 class="text-sm font-semibold box-border leading-[21px] break-words text-center invisible md:text-left md:visible">
                                                                Provide feedback
                                                            </h1>
                                                        </div>
                                                        <div class="box-border gap-x-2 flex break-words gap-y-2 text-center invisible md:text-left md:visible"><button aria-label="Close" type="button" class="relative text-gray-600 content-center self-start bg-transparent grid shrink-0 h-8 justify-center break-words text-center invisible w-8 border p-0 rounded-md border-solid border-transparent md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-25.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <scrollable-region class="box-border block break-words text-center invisible overflow-auto md:text-left md:visible">
                                                    <div class="text-sm box-border grow leading-[21px] break-words text-center invisible overflow-auto p-4 md:text-left md:visible">
                                                        <form class="box-border break-words text-center invisible md:text-left md:visible"><input type="hidden" name="authenticity_token" value="AEcQJsOv9QSVTKEHI97rpIXDBc3Zx7izWAVIrSdki8rHgnXXEFwm04sAaIT04LVYYKAz2LC2zw+w7HA99INCLw==" class="text-black bg-transparent box-border hidden break-words invisible p-0 md:visible" />
                                                            <p class="box-border break-words text-center invisible mb-2.5 md:text-left md:visible">We read every piece of feedback, and take your input very seriously.</p>
                                                            <textarea name="feedback" class="bg-no-repeat shadow-[rgba(31,35,40,0.04)_0px_1px_0px_0px_inset] box-border h-[120px] align-middle invisible w-full border-gray-300 bg-[position:calc(100%_-_8px)_50%] mb-2 px-3 py-2 rounded-md md:visible"></textarea>
                                                            <input name="include_email" aria-label="Include my email address so I can be contacted" type="checkbox" class="bg-no-repeat shadow-[rgba(31,35,40,0.04)_0px_1px_0px_0px_inset] box-border leading-5 break-words align-middle invisible bg-[position:calc(100%_-_8px)_50%] mr-2 p-0 md:visible" />
                                                            <label class="box-border break-words text-center invisible md:text-left md:visible">Include my email address so I can be contacted</label>
                                                        </form>
                                                    </div>
                                                </scrollable-region>
                                                <div class="box-border gap-x-2 flex shrink-0 flex-wrap justify-end break-words gap-y-2 text-center invisible z-[1] pb-4 px-4 md:text-left md:visible"><button type="button" class="relative text-zinc-800 text-sm font-medium bg-slate-50 block leading-5 break-words text-center text-nowrap align-middle invisible border border-gray-300 px-4 py-[5px] rounded-md border-solid md:visible"> Cancel
                                                    </button>
                                                    <button type="submit" class="relative text-white text-sm font-medium bg-green-700 block leading-5 break-words text-center text-nowrap align-middle invisible border border-neutral-800/20 px-4 py-[5px] rounded-md border-solid md:visible"> Submit feedback
                                                    </button>
                                                </div>
                                            </dialog>
                                        </dialog-helper>
                                        <custom-scopes class="box-border block break-words text-center invisible md:text-left md:visible"><dialog-helper class="box-border break-words text-center invisible md:text-left md:visible">
                                                <dialog class="box-border flex-col h-0 max-h-0 max-w-0 break-words text-center invisible w-0 m-auto p-0 rounded-xl inset-y-0 md:text-left md:visible">
                                                    <div class="shadow-[rgb(209,217,224)_0px_-1px_0px_0px_inset] box-border flex flex-col break-words text-center invisible z-[1] pb-2 md:text-left md:visible">
                                                        <div class="items-start box-border gap-x-2 flex break-words gap-y-2 text-center invisible pt-2 px-2 md:text-left md:visible">
                                                            <div class="box-border gap-x-1 flex flex-col grow break-words gap-y-1 text-center invisible pl-2 py-1.5 md:text-left md:visible">
                                                                <h1 class="text-sm font-semibold box-border leading-[21px] break-words text-center invisible md:text-left md:visible">
                                                                    Saved searches
                                                                </h1>
                                                                <h2 class="text-gray-600 text-xs box-border leading-[18px] break-words text-center invisible md:text-left md:visible">Use saved searches to filter your results more quickly</h2>
                                                            </div>
                                                            <div class="box-border gap-x-2 flex break-words gap-y-2 text-center invisible md:text-left md:visible"><button aria-label="Close" type="button" class="relative text-gray-600 content-center self-start bg-transparent grid shrink-0 h-8 justify-center break-words text-center invisible w-8 border p-0 rounded-md border-solid border-transparent md:visible"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-25.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <scrollable-region class="box-border block break-words text-center invisible overflow-auto md:text-left md:visible">
                                                        <div class="text-sm box-border grow leading-[21px] break-words text-center invisible overflow-auto p-4 md:text-left md:visible">
                                                            <div class="box-border break-words text-center invisible md:text-left md:visible"></div>
                                                            <div class="box-border hidden break-words text-center invisible -my-4 md:text-left md:visible">
                                                                <form class="box-border break-words text-center invisible md:text-left md:visible"><input type="hidden" name="authenticity_token" value="aymyxw6xaWJuIwsDN9pITijrdpAl+2GiGMUm5x9JwE5v0dHZmtdp6dj2nKgDSObbIMWRGmZvtRaOPZGbxwfrAw==" class="text-black bg-transparent box-border hidden break-words invisible p-0 md:visible" />
                                                                    <div class="box-border break-words text-center invisible md:text-left md:visible"></div>
                                                                    <input type="hidden" name="custom_scope_id" class="text-black bg-transparent box-border hidden break-words invisible p-0 md:visible" />
                                                                    <div class="box-border break-words text-center invisible my-[15px] md:text-left md:visible"><label class="font-semibold box-border break-words text-center invisible md:text-left md:visible">Name</label>
                                                                        <auto-check src="/search/custom_scopes/check_name" class="box-border break-words text-center invisible md:text-left md:visible"><input type="text" name="custom_scope_name" placeholder="github-ruby" class="bg-slate-50 bg-no-repeat shadow-[rgba(31,35,40,0.04)_0px_1px_0px_0px_inset] box-border leading-5 max-w-full break-words align-middle invisible w-[440px] border border-gray-300 bg-[position:calc(100%_-_8px)_50%] mr-[5px] px-3 py-[5px] rounded-md border-solid md:visible" />
                                                                            <input type="hidden" value="t83b1gbP3O3beqS2MQiCjgeHdPHJQ0hwSJ21Skd1uPTt728e3zYb8+vVsIi3bltA5fwqK+RcqrFe/r5CiS7aWQ==" class="text-black bg-transparent box-border hidden break-words invisible p-0 md:visible" />
                                                                        </auto-check>
                                                                    </div>
                                                                    <div class="box-border break-words text-center invisible my-[15px] md:text-left md:visible"><label class="font-semibold box-border break-words text-center invisible md:text-left md:visible">Query</label>
                                                                        <input type="text" name="custom_scope_query" placeholder="(repo:mona/a OR repo:mona/b) AND lang:python" class="bg-slate-50 bg-no-repeat shadow-[rgba(31,35,40,0.04)_0px_1px_0px_0px_inset] box-border leading-5 max-w-full break-words align-middle invisible w-[440px] border border-gray-300 bg-[position:calc(100%_-_8px)_50%] mr-[5px] px-3 py-[5px] rounded-md border-solid md:visible" />
                                                                    </div>
                                                                    <p class="text-gray-600 text-xs box-border leading-[18px] break-words text-center invisible mb-2.5 md:text-left md:visible">
                                                                        To see all available qualifiers, see our <a href="https://docs.github.com/search-github/github-code-search/understanding-github-code-search-syntax" class="text-blue-600 box-border break-words text-center underline underline-offset-[3.2px] invisible md:text-left md:visible">documentation</a>
                                                                        .
                                                                    </p>
                                                                </form>
                                                            </div>
                                                            <div class="box-border break-words text-center invisible md:text-left md:visible">
                                                                <div class="box-border break-words text-center invisible md:text-left md:visible"></div>
                                                            </div>
                                                        </div>
                                                    </scrollable-region>
                                                    <div class="shadow-[rgb(209,217,224)_0px_1px_0px_0px_inset] box-border gap-x-2 flex shrink-0 flex-wrap justify-end break-words gap-y-2 text-center invisible z-[1] p-4 md:text-left md:visible"><button type="button" class="relative text-zinc-800 text-sm font-medium bg-slate-50 block leading-5 break-words text-center text-nowrap align-middle invisible border border-gray-300 px-4 py-[5px] rounded-md border-solid md:visible"> Cancel
                                                        </button>
                                                        <button type="submit" class="relative text-white text-sm font-medium bg-green-700 block leading-5 break-words text-center text-nowrap align-middle invisible border border-neutral-800/20 px-4 py-[5px] rounded-md border-solid md:visible"> Create saved search
                                                        </button>
                                                    </div>
                                                </dialog>
                                            </dialog-helper>
                                        </custom-scopes>
                                    </div>
                                </qbsearch-input>
                                <div class="relative box-border break-words text-center invisible mr-0 md:text-left md:visible md:mr-3"><a href="/login?return_to=https%3A%2F%2Fgithub.com%2Freadme%2Ffeatured%2Flaravel-community" class="text-sm font-semibold items-center bg-zinc-800 box-border hidden shrink-0 h-8 justify-center leading-[14px] break-words text-center text-nowrap invisible border border-zinc-800 ml-3 px-3 py-1 rounded-md border-solid md:font-normal md:bg-transparent md:inline-flex md:text-left md:visible md:border-0 md:border-none md:border-white">
                                        Sign in
                                    </a>
                                </div>
                                <a href="/signup?ref_cta=Sign+up&ref_loc=header+logged+out&ref_page=%2Freadme%2Ffeatured%2Flaravel-community&source=header" class="text-base font-semibold items-center bg-zinc-800 box-border flex shrink-0 h-10 justify-center leading-4 break-words text-center text-nowrap invisible border border-zinc-800 px-3 py-1 rounded-md border-solid md:text-sm md:font-normal md:bg-transparent md:h-8 md:leading-[14px] md:text-left md:visible md:border-gray-300">
                                    Sign up
                                </a>
                                <button type="button" class="absolute text-black block h-px text-center invisible w-px overflow-hidden p-0 md:hidden md:visible">Resetting focus</button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <div class="relative bg-white bg-[linear-gradient(rgb(255,248,197),rgb(255,248,197))] box-border hidden break-words z-[2] border-yellow-500/40 -mt-px px-4 py-5 border-b border-t border-solid top-[66px] inset-x-0 md:top-[72px]"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-26.svg" alt="Icon" class="text-yellow-700 box-border inline-block h-4 align-text-bottom w-4 mr-3" />
                <span class="box-border hidden break-words">You signed in with another tab or window. <a href="" class="text-blue-600 box-border break-words underline underline-offset-[3.2px]">Reload</a>
                    to refresh your session.</span>
                <span class="box-border hidden break-words">You signed out in another tab or window. <a href="" class="text-blue-600 box-border break-words underline underline-offset-[3.2px]">Reload</a>
                    to refresh your session.</span>
                <span class="box-border hidden break-words">You switched accounts on another tab or window. <a href="" class="text-blue-600 box-border break-words underline underline-offset-[3.2px]">Reload</a>
                    to refresh your session.</span>
                <button type="button" class="relative text-gray-600 font-medium content-center items-center bg-transparent gap-x-1 grid float-right h-8 justify-center min-w-max break-words gap-y-1 text-center w-8 -mt-1 p-0 rounded-md"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-27.svg" alt="Icon" class="text-yellow-700 box-border flex h-4 align-text-bottom w-4" />
                </button>
            </div>
        </div>
        <div class="box-border break-words"><template class="box-border break-words"></template>
        </div>
        <div class="box-border break-words">
            <main class="box-border break-words font-mona_sans">
                <div class="bg-zinc-900 box-border break-words">
                    <div class="relative box-border h-[820px] break-words w-full overflow-hidden">
                        <picture class="box-border break-words"><img alt="" src="https://images.ctfassets.net/s5uo95nf6njh/IVOCc7NZDBNGVdfz4Rkrc/c50ee3663af8f3e0fa12b5ad36833b2f/Github_Laravel__1_.jpg?w=2000&fm=jpg" class="[mask-image:url('https://github.githubassets.com/assets/mask-features-1-c94da4913fea.svg')] aspect-[auto_2000_/_1200] box-border h-full [mask-repeat:no-repeat] [mask-size:cover] object-cover break-words w-full" />
                        </picture>
                        <p class="absolute text-neutral-400 text-xs bg-zinc-900 box-border leading-5 break-words z-[2] mb-20 px-6 py-4 right-0 bottom-0 font-ui_monospace md:mb-0 md:p-10">
                            Artwork: <a href="http://susanhaejinlee.com/" class="box-border break-words">Susan Haejin Lee</a>
                        </p>
                    </div>
                    <div class="relative box-border break-words z-[1] overflow-hidden -mt-10 md:-mt-20">
                        <div class="relative box-border max-w-[1540px] break-words mx-auto pt-4 px-6 md:px-10">
                            <div class="relative box-border break-words pb-4 md:pb-6"><a href="/readme" aria-label="ReadME Project Homepage" class="text-white/70 box-border inline-block break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-28.svg" alt="Icon" class="box-border h-[50px] w-[132px]" />
                                </a>
                            </div>
                            <h1 class="text-white text-6xl font-semibold box-border tracking-[-2.4px] leading-[60px] break-words w-auto mb-6 font-blimone md:text-[89.6px] md:tracking-[-3.584px] md:leading-[89.6px] md:w-[91.6667%]">
                                Is Laravel the happiest developer community on the planet?
                            </h1>
                            <p class="text-neutral-400 text-lg box-border tracking-[0.9px] leading-[27px] break-words uppercase w-auto mb-16 font-mona_sans md:w-[66.6667%]">
                                How the PHP framework maintains a perpetual honeymoon period.
                            </p>
                            <p class="text-neutral-400 box-border tracking-[0.7px] leading-5 break-words uppercase mb-12 font-ui_monospace md:mb-0">
                                Klint Finley // August 8, 2023
                            </p>
                        </div>
                    </div>
                    <div class="box-border max-w-screen-xl break-words mt-10 mx-auto pb-0 px-6 md:mt-24 md:pb-32 md:px-10">
                        <div class="static box-border float-none break-words w-auto mt-0 md:relative md:float-left md:w-[16.6667%] md:mt-[50px]">
                            <div class="relative text-gray-600 box-border leading-5 break-words z-[1] border-indigo-500 mb-0 pt-6 border-t font-ui_monospace md:mb-10">
                                <p class="text-gray-300 box-border break-words mb-2.5"><strong class="text-white font-semibold box-border break-words">The ReadME Project</strong>
                                    amplifies the voices of the open source community: the maintainers, developers, and teams whose contributions move the world forward every day.</p>
                            </div>
                        </div>
                        <div class="static box-border clear-left float-none break-words w-auto mt-6 mb-16 top-auto md:sticky md:float-left md:w-[16.6667%] md:my-0 md:top-32">
                            <ul class="box-border flex flex-row list-none break-words pl-0 md:flex-col">
                                <li class="box-border break-words text-left mr-6 mb-0 md:mr-0 md:mb-6"><a aria-label="Share on Twitter" class="text-blue-500 items-center box-border flex h-[50px] justify-center break-words w-[50px] border border-gray-300/70 rounded-full border-solid"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-29.svg" alt="Icon" class="text-indigo-500 box-border h-5 w-4" />
                                    </a>
                                </li>
                                <li class="box-border break-words text-left mr-6 mb-0 md:mr-0 md:mb-6"><a aria-label="Share on Facebook" class="text-blue-500 items-center box-border flex h-[50px] justify-center break-words w-[50px] border border-gray-300/70 rounded-full border-solid"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-30.svg" alt="Icon" class="text-indigo-500 box-border h-5" />
                                    </a>
                                </li>
                                <li class="box-border break-words text-left mr-6 mb-0 md:mr-0 md:mb-6"><a href="https://www.linkedin.com/sharing/share-offsite/?url=https%3A%2F%2Fgithub.com%2Freadme%2Ffeatured%2Flaravel-community" aria-label="Share on LinkedIn" class="text-blue-500 items-center box-border flex h-[50px] justify-center break-words w-[50px] border border-gray-300/70 rounded-full border-solid"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-31.svg" alt="Icon" class="text-indigo-500 box-border h-5" />
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="box-border break-words">
                            <div class="fixed bg-slate-50 box-border break-words translate-y-[-100.0%] w-full z-[2] left-0 top-0">
                                <div class="items-center box-border flex justify-between break-words px-4 py-6 md:pl-16 md:pr-10 md:py-8"><a href="/readme" class="text-indigo-500 text-base items-center box-border flex leading-6 break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-32.svg" alt="Icon" class="box-border h-7 w-[66px]" />
                                        The ReadME Project</a>
                                    <button aria-label="Open ReadME Project Menu" type="button" class="text-blue-600 bg-transparent block break-words text-center text-nowrap p-0">
                                        <div class="items-center box-border flex break-words text-nowrap"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-33.svg" alt="Icon" class="box-border h-5 text-nowrap align-text-bottom w-5 scale-[0.8px]" />
                                        </div>
                                    </button>
                                </div>
                            </div>
                            <div class="text-base box-border leading-6 break-words w-auto mx-0 md:text-xl md:leading-7 md:w-[70%] md:ml-[25%] md:mr-[5%]">
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words overflow-hidden mb-4 pt-10 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Fathom Analytics CTO <a href="https://github.com/JackEllis" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">Jack Ellis</u>
                                    </a>
                                    decided to completely rewrite the company&#39;s codebase in 2019. Previously it was written in Go. Now it&#39;s written in PHP.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">That might be surprising given that Go is an increasingly popular language—part of a vanguard of relatively new programming languages like Rust, Swift, and Kotlin that have seen <a href="https://redmonk.com/sogrady/2023/05/16/language-rankings-1-23/" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">tremendous growth in recent years</u>
                                    </a>
                                    . PHP on the other hand, is often seen as outdated, despite the fact that it&#39;s evolved considerably over the years and is the language used by 77.5% of all the websites with back-end languages that <a href="https://w3techs.com/technologies/details/pl-php#:~:text=PHP%20is%20used%20by%2077.5,side%20programming%20language%20we%20know" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">w3tech has been able to identify</u>
                                    </a>
                                    , including Wikipedia and countless WordPress sites. In <a href="https://survey.stackoverflow.co/2023/" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">StackOverflow&#39;s 2023 developer survey</u>
                                    </a>
                                    , Go was &quot;admired&quot; by 62.45% of respondents, while only 41.83% admired PHP.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">But Ellis was more familiar with PHP. Plus he said using PHP gave him access to a secret weapon: <a href="https://github.com/laravel" class="text-blue-500 text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px] after:accent-auto after:bg-indigo-500 after:text-white after:text-[14.4px] after:not-italic after:normal-nums after:font-normal after:tracking-[normal] after:leading-[24.48px] after:list-outside after:list-disc after:break-words after:text-start after:indent-[0px] after:normal-case after:visible after:ml-1.5 after:mr-[3px] after:pt-0.5 after:pb-px after:px-1.5 after:rounded-[3px] after:border-separate after:font-mona_sans after:md:text-lg after:md:leading-[30.6px]">Laravel</a>
                                    .</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Laravel is a highly opinionated PHP framework with first-party support for a wide range of features, including authentication, queues, email sending, feature flag management, and billing/payment processing. Ellis said he&#39;d still use Go or Rust if he needed to build infrastructure, but PHP is more than performant enough to handle the two billion serverless functions Fathom processes each day for the hundreds of thousands of websites that use the company’s service. One <a href="https://greenlab.di.uminho.pt/wp-content/uploads/2017/10/sleFinal.pdf" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">oft-cited study</u>
                                    </a>
                                    of programming language performance and energy efficiency found that though PHP lagged JavaScript, it handily outperformed other scripting languages like Python, Ruby, Lua, and Perl. &quot;It&#39;s easier to find PHP developers than Go developers,&quot; Ellis said. &quot;Laravel is the easiest way to build software. We don&#39;t have to hack things together, it saves us hundreds of hours of time.&quot;</p>
                                <aside class="text-base box-border leading-6 break-words w-auto ml-0 mb-20 md:text-xl md:leading-7 md:ml-[-15%] md:w-[120%]">
                                    <p class="relative text-gray-300 text-[28px] font-semibold bg-clip-text bg-[linear-gradient(90deg,rgb(73,105,237),rgb(59,216,109))] box-border leading-[35px] break-words mb-2.5 pt-20 font-hubot_sans before:accent-auto before:bg-clip-text before:bg-indigo-500 before:text-gray-300 before:block before:text-[98px] before:not-italic before:normal-nums before:font-bold before:tracking-[normal] before:leading-[98px] before:list-outside before:list-disc before:break-words before:absolute before:text-start before:indent-[0px] before:normal-case before:visible before:border-separate before:left-0 before:top-0 before:font-hubot_sans">Laravel is the easiest way to build software. We don&#39;t have to hack things together, it saves us hundreds of hours of time.<a href="https://twitter.com/intent/tweet?url=https://github.com/readme/featured/laravel-community&text=%E2%80%9CLaravel%20is%20the%20easiest%20way%20to%20build%20software.%20We%20don%27t%20have%20to%20hack%20things%20together,%20it%20saves%20us%20hundreds%20of%20hours%20of%20time.%E2%80%9D" aria-label="Tweet: Laravel is the easiest way to build software. We don't have to hack things together, it saves us hundreds of hours of time." class="text-blue-500 font-normal box-border break-words ml-2 p-1"><span class="[mask-image:url('https://github.githubassets.com/assets/twitter-ef02b23ebcc5.svg')] bg-blue-600 box-border inline-block invert-[1] h-[19.6px] [mask-repeat:no-repeat] break-words w-[19.6px] [mask-position:50%]"></span>
                                        </a>
                                    </p>
                                </aside>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"><a href="https://github.com/aarondfrancis" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">Aaron Francis</u>
                                    </a>
                                    , a developer educator at PlanetScale and maintainer of the Laravel module <a href="https://github.com/hammerstonedev/sidecar" class="text-blue-500 text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px] after:accent-auto after:bg-indigo-500 after:text-white after:text-[14.4px] after:not-italic after:normal-nums after:font-normal after:tracking-[normal] after:leading-[24.48px] after:list-outside after:list-disc after:break-words after:text-start after:indent-[0px] after:normal-case after:visible after:ml-1.5 after:mr-[3px] after:pt-0.5 after:pb-px after:px-1.5 after:rounded-[3px] after:border-separate after:font-mona_sans after:md:text-lg after:md:leading-[30.6px]">Sidecar</a>
                                    , echoes Ellis&#39;s sentiment. &quot;Laravel enables me to be incredibly productive, and it&#39;s a joy to use,&quot; he said. &quot;An incredible amount of care goes into everything, from documentation to code comments.&quot;</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Developers tend to be passionate about their favorite tools, but the shine can wear off over time. Laravel has been around since 2011, but the community seems to be in a perpetual honeymoon period. &quot;They just seem so happy,&quot; JavaScript developer <a href="https://github.com/adamelmore" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">Adam Elmore</u>
                                    </a>
                                    , who has only <a href="https://www.youtube.com/watch?v=Spwv0RbITmE" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">recently dipped his toe</u>
                                    </a>
                                    into the Laravel waters. &quot;Other communities can be so toxic, but Laravel developers are just content to build stuff.&quot;</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">So how did the Laravel community build such a well-loved platform? By ignoring trends and sweating the details.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <h3 class="text-white text-2xl font-semibold box-border leading-[30px] break-words mt-10 mb-4"><b class="box-border break-words">Outside the hype cycle</b>
                                </h3>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Laravel creator <a href="https://github.com/taylorotwell" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">Taylor Otwell</u>
                                    </a>
                                    learned PHP in 2008, at the peak of the Ruby on Rails hype. &quot;Ruby on Rails was very Mac-focused, and I just had a cheap Windows computer,&quot; Otwell explained. &quot;You could write Ruby code on Windows, but you were sort of fighting against the ecosystem. PHP was more natural.&quot; Plus, it was easy to deploy PHP applications because the language was supported by practically every web host in existence. There were a few <a href="https://en.wikipedia.org/wiki/Model–view–controller" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">model-view-controller</u>
                                    </a>
                                    frameworks for PHP, some of which aimed to provide a &quot;Rails-like&quot; experience. But none was as comprehensive as Otwell wanted. So he built his own and released the first version in 2011.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Laravel wasn&#39;t an overnight success, but Otwell kept working on it. One big break came a few months after the first release of Laravel in 2011, when helpdesk software company Userscape hired him to work full-time on Laravel. &quot;They used PHP and wanted to modernize a few things and saw Laravel as a path to that,&quot; Otwell said. &quot;It was a big risk on their part. Laravel was new and there was still a lot to add.&quot;</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Being able to focus full-time on Laravel helped Otwell set the project apart from other communities. Not only was he able to spend more time building features, writing documentation, and refining the developer experience, but he also spent lots of time engaging with the community, earning their trust, and learning what they needed. He founded his own company, also called Laravel, in 2014, which offers cloud hosting services for the framework. Otwell still works on the open source Laravel framework full-time while paying other developers to work on the paid services. It&#39;s a synergistic relationship: The better Laravel is, the more likely people are to use it, therefore there are more people interested in using the company&#39;s cloud platform.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Otwell said he tries to ignore hype cycles and just focuses on making Laravel as good as it can be. For example, Laravel, the company and the framework, avoided the crypto trend because Otwell didn&#39;t see any way it would make the Laravel developer experience better. On the other hand, he embraces new technologies and trends when there&#39;s an obvious benefit. The launch of the serverless solution Laravel Vapor is an example. </p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Today, the Laravel community is looking into the ways artificial intelligence can be leveraged to improve the developer experience. For years, Laravel has had an error-handling feature developed by a third party, the Belgian software development agency <a href="https://github.com/spatie" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">Spatie</u>
                                    </a>
                                    , that helps developers understand where they went wrong as clearly as possible. That&#39;s table stakes for any language or framework these days. But now Spatie has developed an OpenAI-based error handling feature that also provides suggestions for fixing the errors.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <h3 class="text-white text-2xl font-semibold box-border leading-[30px] break-words mt-10 mb-4"><b class="box-border break-words">The Laravel way</b>
                                </h3>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Laravel’s “batteries included” nature is one of the most cited reasons that so many developers love the framework. It’s particularly comprehensive in its approach. It may have started out trying to catch up with Rails, but fans say it&#39;s now surpassed Rails in some ways. &quot;Every web application needs queues, and with Laravel you get them for free right out of the box,&quot; Francis said. &quot;In other ecosystems, queues support would be a paid add-on.”</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">&quot;Everything in JavaScript is fragmented,&quot; said Elmore, the JavaScript developer. &quot;We don&#39;t really have anything as comprehensive as Laravel.&quot; Indeed, the ability to mix and match a variety of JavaScript libraries into a custom solution is part of the appeal of JavaScript for many developers. Not everyone wants something as opinionated as Laravel. But Laravel developers cite the enormous amount of time they save seeking out, evaluating, and integrating third-party modules as a huge draw. And when a third-party module is required, there are plenty of well-supported third-party options. For example, <a href="https://github.com/livewire/livewire" class="text-blue-500 text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px] after:accent-auto after:bg-indigo-500 after:text-white after:text-[14.4px] after:not-italic after:normal-nums after:font-normal after:tracking-[normal] after:leading-[24.48px] after:list-outside after:list-disc after:break-words after:text-start after:indent-[0px] after:normal-case after:visible after:ml-1.5 after:mr-[3px] after:pt-0.5 after:pb-px after:px-1.5 after:rounded-[3px] after:border-separate after:font-mona_sans after:md:text-lg after:md:leading-[30.6px]">Livewire</a>
                                    , by <a href="https://github.com/calebporzio" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">Caleb Porzio</u>
                                    </a>
                                    , adds a capability that turns Laravel into a <a href="https://github.com/readme/featured/server-side-languages-for-front-end" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">full-stack framework without requiring developers to write a line of JavaScript</u>
                                    </a>
                                    . Spatie alone has open sourced hundreds of Laravel modules.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Then there&#39;s the documentation. Otwell is particularly famous for the effort he puts into code comments, endeavoring to make each one exactly three lines long, with each line slightly shorter than the last. It&#39;s the sort of thing that might sound trivial but reveals the amount of thought and care that goes into every aspect of the framework.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Beyond the framework itself, however, is the community. &quot;When I found Laravel, I didn&#39;t know how good it was technically, but the community was really nice and I wanted to be a part of it,&quot; said developer <a href="https://github.com/zuzana-kunckova" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">Zuzana Kunckova</u>
                                    </a>
                                    . Kunckova said Otwell and the other community leaders are exceedingly approachable, which makes the whole community more welcoming.</p>
                                <aside class="text-base box-border leading-6 break-words w-auto ml-0 mb-20 md:text-xl md:leading-7 md:ml-[-15%] md:w-[120%]">
                                    <p class="relative text-gray-300 text-[28px] font-semibold bg-clip-text bg-[linear-gradient(90deg,rgb(73,105,237),rgb(59,216,109))] box-border leading-[35px] break-words mb-2.5 pt-20 font-hubot_sans before:accent-auto before:bg-clip-text before:bg-indigo-500 before:text-gray-300 before:block before:text-[98px] before:not-italic before:normal-nums before:font-bold before:tracking-[normal] before:leading-[98px] before:list-outside before:list-disc before:break-words before:absolute before:text-start before:indent-[0px] before:normal-case before:visible before:border-separate before:left-0 before:top-0 before:font-hubot_sans">When I found Laravel, I didn&#39;t know how good it was technically, but the community was really nice and I wanted to be a part of it.<a href="https://twitter.com/intent/tweet?url=https://github.com/readme/featured/laravel-community&text=%E2%80%9CWhen%20I%20found%20Laravel,%20I%20didn%27t%20know%20how%20good%20it%20was%20technically,%20but%20the%20community%20was%20really%20nice%20and%20I%20wanted%20to%20be%20a%20part%20of%20it.%E2%80%9D" aria-label="Tweet: When I found Laravel, I didn't know how good it was technically, but the community was really nice and I wanted to be a part of it." class="text-blue-500 font-normal box-border break-words ml-2 p-1"><span class="[mask-image:url('https://github.githubassets.com/assets/twitter-ef02b23ebcc5.svg')] bg-blue-600 box-border inline-block invert-[1] h-[19.6px] [mask-repeat:no-repeat] break-words w-[19.6px] [mask-position:50%]"></span>
                                        </a>
                                    </p>
                                </aside>
                                <picture class="text-base box-border leading-6 break-words md:text-xl md:leading-7"><img alt="Person with short hair and glasses working on a laptop, smiling." src="https://images.ctfassets.net/s5uo95nf6njh/71uHMA6V1468cMqdmv9mQW/2b2692344ad2f1a8eae3b942301cf447/iStock-1346563217.jpg?w=2400&fm=jpg" class="relative text-base aspect-[auto_2400_/_1350] box-border leading-6 max-w-full break-words w-full my-10 md:text-xl md:leading-7" />
                                </picture>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">However, there were few women visible in the community when she started. &quot;The men were nice, but when you don&#39;t see anyone who looks like you, it&#39;s awkward and it makes you question whether you belong,&quot; she said. Inspired by <a href="https://github.com/readme/featured/women-in-tech-python" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">PyLadies</u>
                                    </a>
                                    and <a href="https://github.com/ReactJSGirls" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">React Girls</u>
                                    </a>
                                    , she founded <a href="https://github.com/larabelles" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">Larabelles</u>
                                    </a>
                                    , a community for PHP and Laravel developers under-represented due to their gender. &quot;I might be biased, but I think the community has changed for the better,&quot; she said. &quot;For example, there are more women speaking at Laracon now.&quot;</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">One thing that makes the community stand out is how focused it is on outcomes, rather than the internal workings of Laravel. As Elmore put it, the community is content to build stuff with Laravel, rather than debating the finer points of what Otwell and the Laravel team should do.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">&quot;There are people who don&#39;t like certain things, but in general it&#39;s the most satisfied community I&#39;ve ever interacted with,&quot; said <a href="https://github.com/themsaid" class="text-blue-500 text-base box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]"><u class="text-base box-border leading-[27.2px] break-words underline md:text-xl md:leading-[34px]">Mohamed Said</u>
                                    </a>
                                    , a former Laravel employee who is now VP of infrastructure at the Dubai cloud-based restaurant software company Foodics.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">One way of looking at it is that Laravel attracts developers who would prefer not to spend so much time thinking about and fighting over these sorts of implementation details. Almost by definition, the community consists of people who have bought into Otwell&#39;s approach to building software. Anyone who doesn&#39;t like the opinions baked into Laravel is likely to bounce off it rather than spend time starting flame wars. That&#39;s not to say every Laravel user likes every aspect of the framework, or that Otwell doesn&#39;t listen to the community&#39;s input. But it does lead to fewer arguments. &quot;We&#39;re not debating the best way to do authentication because it&#39;s already baked in,&quot; Ellis said. &quot;It may or may not be the best way to do authentication, but we don&#39;t have to spend time arguing over it.&quot;</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">That could make Laravel&#39;s formula for developer happiness hard to reproduce. But everyone we spoke to agrees that Otwell&#39;s laser-focus on developer experience is something all maintainers can learn from. His attention to detail, from code to documentation, provides a strong example for others to follow. “Taylor is constantly looking for ‘papercuts,’ little annoyances that aren&#39;t that bad, but suck a little,” Francis said. “If he can fix enough of those minor things it adds up into something that just feels good to use.”</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">“Other tools focus too much on correctness and explicitness and not enough on developer experience,&quot; Said observed. &quot;Laravel helps you deliver as much as possible with the least amount of code. When you see how much value you deliver, you get a sense of satisfaction that helps you keep on delivering.&quot;</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Kunckova, meanwhile, points to kindness as the key ingredient in what makes Laravel successful. “The community is what it is because people actively try to make it nice, it didn’t happen by accident,” she said. “There is a drive among the people to be nice to each other, encouraging empathy and kindness. I think if more communities could adopt this approach, the internet would be a much nicer place overall.”</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <h3 class="text-white text-2xl font-semibold box-border leading-[30px] break-words mt-10 mb-4"><b class="box-border break-words">Why isn&#39;t everyone using it</b>
                                </h3>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">The enthusiasm surrounding Laravel raises the question: If Laravel is so great, why isn&#39;t everyone using it? In a word: PHP. &quot;The reluctance I&#39;ve seen from companies has nothing to do with Laravel but with PHP&#39;s reputation,&quot; Said remarked. &quot;People have an outdated idea of PHP based on what it was like 15 years ago.&quot;</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">This is a shame, Laravel developers agree, because the language is much better than most people realize. Said admits the language once struggled to keep up with its peers in terms of both features and developer ergonomics. But PHP has changed enormously over the years, providing an experience Francis describes as on par with that of Ruby or Python. The language has support for strong types—a boon for enterprise development—as well as first-class functions, concurrency, websockets, and much more. &quot;Our package manager, Composer, is the best in the game,&quot; Francis said.</p>
                                <aside class="text-base box-border leading-6 break-words w-auto ml-0 mb-20 md:text-xl md:leading-7 md:ml-[-15%] md:w-[120%]">
                                    <p class="relative text-gray-300 text-[28px] font-semibold bg-clip-text bg-[linear-gradient(90deg,rgb(73,105,237),rgb(59,216,109))] box-border leading-[35px] break-words mb-2.5 pt-20 font-hubot_sans before:accent-auto before:bg-clip-text before:bg-indigo-500 before:text-gray-300 before:block before:text-[98px] before:not-italic before:normal-nums before:font-bold before:tracking-[normal] before:leading-[98px] before:list-outside before:list-disc before:break-words before:absolute before:text-start before:indent-[0px] before:normal-case before:visible before:border-separate before:left-0 before:top-0 before:font-hubot_sans">The reluctance I&#39;ve seen from companies has nothing to do with Laravel but with PHP&#39;s reputation. <a href="https://twitter.com/intent/tweet?url=https://github.com/readme/featured/laravel-community&text=%E2%80%9CThe%20reluctance%20I%27ve%20seen%20from%20companies%20has%20nothing%20to%20do%20with%20Laravel%20but%20with%20PHP%27s%20reputation.%20%E2%80%9D" aria-label="Tweet: The reluctance I've seen from companies has nothing to do with Laravel but with PHP's reputation. " class="text-blue-500 font-normal box-border break-words ml-2 p-1"><span class="[mask-image:url('https://github.githubassets.com/assets/twitter-ef02b23ebcc5.svg')] bg-blue-600 box-border inline-block invert-[1] h-[19.6px] [mask-repeat:no-repeat] break-words w-[19.6px] [mask-position:50%]"></span>
                                        </a>
                                    </p>
                                </aside>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Laravel is still growing in popularity, at least as measured by downloads and conference attendance. That might be mostly because existing PHP developers are adopting it. But Kunckova&#39;s experience shows that Laravel can appeal to new developers who just want to get things done. Elmore isn&#39;t ready to give up JavaScript for Laravel just yet, but he says his videos have prompted more people to give Laravel, and PHP by extension, a look.</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]">Otwell doesn&#39;t think PHP will ever be &quot;cool&quot; again and he prefers to spend his time making Laravel as good as it can be rather than evangelizing PHP. But Said, who lives in Dubai, has a different perspective. &quot;PHP isn&#39;t cool in Silicon Valley, but here it&#39;s the complete opposite,&quot; he said. &quot;People get excited when they hear a company uses Laravel. It <i class="text-base italic box-border leading-[27.2px] break-words md:text-xl md:leading-[34px]">is</i>
                                    cool here.&quot;</p>
                                <p class="text-gray-300 text-base box-border leading-[27.2px] break-words mb-4 md:text-xl md:leading-[34px]"></p>
                            </div>
                        </div>
                        <div class="box-border break-words w-auto ml-0 mt-8 mb-20 md:w-[66.6667%] md:ml-[25%] md:mt-10 md:-mb-10"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-37.svg" alt="Icon" class="box-border inline-block h-9 align-text-bottom w-9" />
                        </div>
                    </div>
                    <div class="bg-white box-border break-words overflow-hidden py-8 md:py-10">
                        <div class="box-border max-w-screen-xl break-words mx-auto px-4">
                            <h2 class="text-white text-xl font-bold border-b-gray-300 box-border tracking-[-0.2px] leading-6 break-words mb-10 pb-6 border-t-white border-x-white border-b font-mona_sans md:text-2xl md:font-extrabold md:tracking-[-0.24px] md:leading-7">
                                More stories
                            </h2>
                            <div class="box-border block break-words mx-0 md:flex md:-mx-6">
                                <div class="box-border flex flex-col min-h-0 min-w-0 break-words w-auto px-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:px-6"><a href="/readme/featured/disability-creativity" class="text-blue-600 box-border block break-words">
                                        <figure class="relative box-border break-words overflow-hidden mb-8">
                                            <picture class="box-border break-words"><img alt="Photo of Featured Article" src="https://images.ctfassets.net/s5uo95nf6njh/9MBUXeNZV29Ix5IfPQ8rN/7f173d6cd8b536e9cba79bf8343a5cd1/Hero_art.jpg?w=1200&fm=jpg" class="aspect-[auto_1200_/_1400] box-border break-words w-full" />
                                            </picture>
                                        </figure>
                                        <h3 class="text-white text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words mb-8 font-hubot_sans md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><span class="text-zinc-800 text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"> Coding accessibility: Disability as catalyst for creativity</span>
                                            </span>
                                        </h3>
                                    </a>
                                    <div class="text-gray-600 box-border tracking-[0.7px] leading-5 break-words uppercase font-ui_monospace">
                                        Featured Article
                                    </div>
                                </div>
                                <div class="box-border flex flex-col min-h-0 min-w-0 break-words w-auto px-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:px-6"><a href="/readme/featured/nuclear-fusion-open-source" class="text-blue-600 box-border block break-words">
                                        <figure class="relative box-border break-words overflow-hidden mb-8">
                                            <picture class="box-border break-words"><img alt="Photo of Featured Article" src="https://images.ctfassets.net/s5uo95nf6njh/2i5NHR3USScJM2AP330lku/9f7255174298f1fe6b05a146d2769b45/Fina1.jpg?w=1200&fm=jpg" class="aspect-[auto_1200_/_1400] box-border break-words w-full" />
                                            </picture>
                                        </figure>
                                        <h3 class="text-white text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words mb-8 font-hubot_sans md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><span class="text-zinc-800 text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">Open source is fueling the future of nuclear physics</span>
                                            </span>
                                        </h3>
                                    </a>
                                    <div class="text-gray-600 box-border tracking-[0.7px] leading-5 break-words uppercase font-ui_monospace">
                                        Featured Article
                                    </div>
                                </div>
                                <div class="box-border flex flex-col min-h-0 min-w-0 break-words w-auto px-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:px-6"><a href="/readme/featured/open-source-accessibility" class="text-blue-600 box-border block break-words">
                                        <figure class="relative box-border break-words overflow-hidden mb-8">
                                            <picture class="box-border break-words"><img alt="Photo of Featured Article" src="https://images.ctfassets.net/s5uo95nf6njh/2wJlxTfFJBLfBJG6d4Q8YB/1127b81d7e700aa25c7041ceb8ffb441/Feature_Github_Hero_Accessibility.jpg?w=1200&fm=jpg" class="aspect-[auto_1200_/_1400] box-border break-words w-full" />
                                            </picture>
                                        </figure>
                                        <h3 class="text-white text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words mb-8 font-hubot_sans md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><span class="text-zinc-800 text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">From gaming with your eyes to coding with AI: New frontiers for accessibility</span>
                                            </span>
                                        </h3>
                                    </a>
                                    <div class="text-gray-600 box-border tracking-[0.7px] leading-5 break-words uppercase font-ui_monospace">
                                        Featured Article
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white box-border break-words overflow-hidden py-6 md:py-10">
                        <div class="box-border max-w-[1540px] break-words mx-auto px-6 md:px-10">
                            <div class="box-border block break-words md:flex">
                                <div class="relative items-center bg-neutral-900 bg-[url('https://github.githubassets.com/assets/readme-bg-pattern-5d0f06c216be.png')] box-border flex min-h-0 min-w-0 break-words w-auto md:min-h-[auto] md:min-w-[auto] md:w-[83.3333%]">
                                    <div class="relative box-border break-words w-auto px-4 py-10 md:w-[58.3333%] md:pl-16 md:pr-10 md:py-16">
                                        <h2 class="text-white text-[52px] box-border tracking-[-1.3px] leading-[57.2px] break-words mb-10 font-blimone md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]">About The <br class="text-[52px] box-border hidden tracking-[-1.3px] leading-[57.2px] break-words md:text-[57.6px] md:inline md:tracking-[-1.44px] md:leading-[63.36px]" />
                                            ReadME Project</h2>
                                        <p class="text-white text-base box-border leading-6 break-words mb-10 md:text-xl md:leading-7">Coding is usually seen as a solitary activity, but it’s actually the world’s largest community effort led by open source maintainers, contributors, and teams. These unsung heroes put in long hours to build software, fix issues, field questions, and manage communities.</p>
                                        <p class="text-white text-base box-border leading-6 break-words mb-10 md:text-xl md:leading-7">The ReadME Project is part of GitHub’s ongoing effort to amplify the voices of the developer community. It’s an evolving space to engage with the community and explore the stories, challenges, technology, and culture that surround the world of open source.</p>
                                        <div class="box-border flex break-words">
                                            <h3 class="text-white text-base font-semibold box-border tracking-[-0.64px] leading-6 break-words uppercase mr-6 font-blimone md:text-xl md:tracking-[-0.8px] md:leading-7">Follow us:</h3>
                                            <ul class="items-center box-border flex list-none break-words pl-0">
                                                <li class="box-border break-words text-left mr-6"><a href="https://twitter.com/github" aria-label="Follow on Twitter" class="text-blue-600 items-center box-border flex justify-center break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-38.svg" alt="Icon" class="text-gray-300 box-border h-5 w-4" />
                                                    </a>
                                                </li>
                                                <li class="box-border break-words text-left mr-6"><a href="https://www.facebook.com/GitHub" aria-label="Follow on Facebook" class="text-blue-600 items-center box-border flex justify-center break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-39.svg" alt="Icon" class="text-gray-300 box-border h-5" />
                                                    </a>
                                                </li>
                                                <li class="box-border break-words text-left mr-6"><a href="https://www.instagram.com/github" aria-label="Follow on Instagram" class="text-blue-600 items-center box-border flex justify-center break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-40.svg" alt="Icon" class="text-gray-300 box-border h-5" />
                                                    </a>
                                                </li>
                                                <li class="box-border break-words text-left mr-6"><a href="https://www.linkedin.com/company/github" aria-label="Follow on LinkedIn" class="text-blue-600 items-center box-border flex justify-center break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-41.svg" alt="Icon" class="text-gray-300 box-border h-5" />
                                                    </a>
                                                </li>
                                                <li class="box-border break-words text-left mr-6"><a href="/readme.rss" aria-label="Grab the ReadME Project RSS link" class="text-blue-600 items-center box-border flex justify-center break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-42.svg" alt="Icon" class="text-gray-300 box-border h-5" />
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="relative text-white bg-indigo-500 box-border min-h-0 min-w-0 break-words w-auto z-[1] ml-0 my-0 px-4 py-10 md:ml-[-25%] md:min-h-[auto] md:min-w-[auto] md:w-[41.6667%] md:mt-16 md:-mb-16 md:px-16 md:py-20">
                                    <h4 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words uppercase font-blimone md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><a href="https://github.com/readme/nominate" class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">Nominate a developer<span class="text-2xl items-start box-border inline-flex tracking-[-0.6px] leading-[26.4px] break-words ml-1 md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-43.svg" alt="Icon" class="text-2xl box-border h-6 tracking-[-0.6px] leading-[26.4px] align-text-bottom w-6 md:text-[25.6px] md:h-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:w-[25.6px]" />
                                            </span>
                                        </a>
                                    </h4>
                                    <p class="text-base box-border leading-6 break-words md:text-xl md:leading-7">Nominate inspiring developers and projects you think we should feature in The ReadME Project.</p>
                                    <h4 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words uppercase pt-10 font-blimone md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:pt-16"><a href="https://github.com/sponsors" class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">Support the community<span class="text-2xl items-start box-border inline-flex tracking-[-0.6px] leading-[26.4px] break-words ml-1 md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-43.svg" alt="Icon" class="text-2xl box-border h-6 tracking-[-0.6px] leading-[26.4px] align-text-bottom w-6 md:text-[25.6px] md:h-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:w-[25.6px]" />
                                            </span>
                                        </a>
                                    </h4>
                                    <p class="text-base box-border leading-6 break-words md:text-xl md:leading-7">Recognize developers working behind the scenes and help open source projects get the resources they need.</p>
                                    <h4 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words uppercase pt-10 font-blimone md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:pt-16"><a aria-label="Sign up for the newsletter (opens in a new tab)" href="https://resources.github.com/newsletter-open-source/" class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">
                                            Sign up for the newsletter
                                            <span class="text-2xl items-start box-border inline-flex tracking-[-0.6px] leading-[26.4px] break-words ml-1 md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-43.svg" alt="Icon" class="text-2xl box-border h-6 tracking-[-0.6px] leading-[26.4px] align-text-bottom w-6 md:text-[25.6px] md:h-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:w-[25.6px]" />
                                            </span>
                                        </a>
                                    </h4>
                                    <p class="text-base box-border leading-6 break-words md:text-xl md:leading-7">Sharpen your open source skills with tips, tools, and insights. Delivered monthly.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <footer role="contentinfo" class="relative box-border break-words pt-10">
            <h2 class="absolute text-2xl font-semibold box-border h-px leading-9 w-px overflow-hidden">Site-wide Links</h2>
            <div class="box-border max-w-screen-xl break-words mx-auto px-4">
                <div class="box-border flex flex-wrap break-words mb-8 py-8">
                    <section class="box-border break-words w-full mb-8 pr-0 md:w-[33.3333%] md:pr-6"><a href="/" aria-label="Go to GitHub homepage" class="box-border inline-block break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-44.svg" alt="Icon" class="box-border h-[30px]" />
                        </a>
                        <h3 class="font-semibold box-border break-words mt-6">Subscribe to our developer newsletter</h3>
                        <p class="text-gray-600 box-border break-words mb-4">Get tips, technical guides, and best practices. Twice a month.</p>
                        <a href="https://resources.github.com/newsletter/" class="relative text-base font-bold shadow-[rgba(255,255,255,0)_0px_0px_0px_1px_inset] box-border inline-block leading-4 break-words text-center text-nowrap align-middle z-[1] border mb-6 px-6 py-4 rounded-md border-solid border-black/30">
                            Subscribe


                        </a>
                    </section>
                    <nav class="box-border break-words w-6/12 mb-10 pl-0 pr-4 md:w-[16.6667%] md:mb-2 md:pl-6 md:pr-0">
                        <h3 class="text-gray-600 box-border break-words mb-4 font-ui_monospace">
                            Product
                        </h3>
                        <ul class="text-gray-600 box-border list-none break-words pl-0">
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/features" class="box-border break-words">Features</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/enterprise" class="box-border break-words">Enterprise</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/features/copilot" class="box-border break-words">Copilot</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/features/ai" class="box-border break-words">AI</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/security" class="box-border break-words">Security</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/pricing" class="box-border break-words">Pricing</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/team" class="box-border break-words">Team</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://resources.github.com/" class="box-border break-words">Resources</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://github.com/github/roadmap" class="box-border break-words">Roadmap</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://resources.github.com/devops/tools/compare" class="box-border break-words">Compare GitHub</a>
                            </li>
                        </ul>
                    </nav>
                    <nav class="box-border break-words w-6/12 mb-10 pl-0 pr-4 md:w-[16.6667%] md:mb-2 md:pl-6 md:pr-0">
                        <h3 class="text-gray-600 box-border break-words mb-4 font-ui_monospace">
                            Platform
                        </h3>
                        <ul class="box-border list-none break-words pl-0">
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://docs.github.com/get-started/exploring-integrations/about-building-integrations" class="text-gray-600 box-border break-words">Developer API</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://partner.github.com/" class="text-gray-600 box-border break-words">Partners</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://github.com/edu" class="text-gray-600 box-border break-words">Education</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://cli.github.com/" class="text-gray-600 box-border break-words">GitHub CLI</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://desktop.github.com/" class="text-gray-600 box-border break-words">GitHub Desktop</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://github.com/mobile" class="text-gray-600 box-border break-words">GitHub Mobile</a>
                            </li>
                        </ul>
                    </nav>
                    <nav class="box-border break-words w-6/12 mb-10 pl-0 pr-4 md:w-[16.6667%] md:mb-2 md:pl-6 md:pr-0">
                        <h3 class="text-gray-600 box-border break-words mb-4 font-ui_monospace">
                            Support
                        </h3>
                        <ul class="box-border list-none break-words pl-0">
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://docs.github.com/" class="text-gray-600 box-border break-words">Docs</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://github.community/" class="text-gray-600 box-border break-words">Community Forum</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://services.github.com/" class="text-gray-600 box-border break-words">Professional Services</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/enterprise/premium-support" class="text-gray-600 box-border break-words">Premium Support</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://skills.github.com/" class="text-gray-600 box-border break-words">Skills</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://www.githubstatus.com/" class="text-gray-600 box-border break-words">Status</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://support.github.com/?tags=dotcom-footer" class="text-gray-600 box-border break-words">Contact GitHub</a>
                            </li>
                        </ul>
                    </nav>
                    <nav class="box-border break-words w-6/12 mb-10 pl-0 pr-4 md:w-[16.6667%] md:mb-2 md:pl-6 md:pr-0">
                        <h3 class="text-gray-600 box-border break-words mb-4 font-ui_monospace">
                            Company
                        </h3>
                        <ul class="box-border list-none break-words pl-0">
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://github.com/about" class="text-gray-600 box-border break-words">About</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://github.com/why-github" class="text-gray-600 box-border break-words">Why GitHub</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/customer-stories?type=enterprise" class="text-gray-600 box-border break-words">Customer stories</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://github.blog/" class="text-gray-600 box-border break-words">Blog</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/readme" class="text-gray-600 box-border break-words">The ReadME Project</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://github.careers/" class="text-gray-600 box-border break-words">Careers</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/newsroom" class="text-gray-600 box-border break-words">Newsroom</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="/about/diversity" class="text-gray-600 box-border break-words">Inclusion</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://socialimpact.github.com/" class="text-gray-600 box-border break-words">Social Impact</a>
                            </li>
                            <li class="box-border leading-[17.5px] break-words text-left mb-4"><a href="https://shop.github.com/" class="text-gray-600 box-border break-words">Shop</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="bg-slate-50 box-border break-words">
                <div class="text-xs items-center box-border gap-x-4 block justify-between leading-[18px] max-w-screen-xl break-words gap-y-4 mx-auto px-4 py-6 md:flex">
                    <nav aria-label="Legal and Resource Links" class="box-border min-h-0 min-w-0 break-words md:min-h-[auto] md:min-w-[auto]">
                        <ul class="text-gray-600 box-border gap-x-4 flex flex-wrap list-none break-words pl-0">
                            <li class="box-border break-words text-left">
                                © <time class="box-border break-words">2025</time>
                                GitHub, Inc.
                            </li>
                            <li class="box-border break-words text-left"><a href="https://docs.github.com/site-policy/github-terms/github-terms-of-service" class="box-border break-words">Terms</a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://docs.github.com/site-policy/privacy-policies/github-privacy-statement" class="box-border break-words">Privacy</a>
                                <a href="https://github.com/github/site-policy/pull/582" class="box-border break-words">(Updated 02/2024)<time class="absolute box-border block h-px w-px overflow-hidden">02/2024</time>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="/sitemap" class="box-border break-words">Sitemap</a>
                            </li>
                            <li class="box-border break-words text-left"><a href="/git-guides" class="box-border break-words">What is Git?</a>
                            </li>
                            <li class="box-border break-words text-left"><cookie-consent-link class="box-border block break-words"><button type="button" class="bg-transparent break-words text-center p-0">
                                        Manage cookies
                                    </button>
                                </cookie-consent-link>
                            </li>
                            <li class="box-border break-words text-left"><cookie-consent-link class="box-border block break-words"><button type="button" class="bg-transparent break-words p-0">
                                        Do not share my personal information
                                    </button>
                                </cookie-consent-link>
                            </li>
                        </ul>
                    </nav>
                    <nav aria-label="GitHub's Social Media Links" class="relative items-center box-border gap-x-10 flex flex-wrap justify-normal min-h-0 min-w-0 break-words gap-y-1 mt-4 md:justify-end md:min-h-[auto] md:min-w-[460px] md:mt-0">
                        <ul class="items-center box-border gap-x-4 flex leading-3 list-none break-words gap-y-4 pl-0">
                            <li class="box-border break-words text-left"><a href="https://www.linkedin.com/company/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-45.svg" alt="Icon" class="box-border h-[18px] w-[19px]" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on LinkedIn</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://www.instagram.com/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-46.svg" alt="Icon" class="box-border h-[18px] w-[18px]" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on Instagram</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://www.youtube.com/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-47.svg" alt="Icon" class="box-border h-4 w-[23px]" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on YouTube</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://x.com/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-48.svg" alt="Icon" class="box-border h-4 w-4" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on X</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://www.tiktok.com/@github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-49.svg" alt="Icon" class="box-border h-[18px] w-[18px]" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on TikTok</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://www.twitch.tv/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-50.svg" alt="Icon" class="box-border h-[18px] w-[18px]" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on Twitch</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://github.com/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-51.svg" alt="Icon" class="box-border h-5 w-5" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub’s organization on GitHub</span>
                                </a>
                            </li>
                        </ul>
                        <locale-selector class="box-border block break-words"><experimental-action-menu class="text-gray-600 box-border break-words"><button role="button" aria-label="English - Select language" type="button" class="relative text-zinc-800 text-sm font-medium items-center bg-transparent gap-x-1 flex fill-gray-600 h-8 justify-between leading-[21px] min-w-max break-words gap-y-1 text-center p-0 rounded-md"><span class="content-center items-center box-border grid fill-gray-600 grow shrink-0 [grid-template-areas:'leadingVisual_text_trailingVisual'] grid-cols-[min-content_minmax(0px,auto)_min-content] justify-center break-words"><span class="box-border block fill-gray-600 col-end-[text] col-start-[text] row-end-[text] row-start-[text] leading-[19.999px] break-words text-nowrap"><span class="box-border fill-gray-600 break-words text-nowrap"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-52.svg" alt="Icon" class="text-gray-600 box-border inline-block h-4 text-nowrap align-text-bottom w-4 mr-1" />
                                                <span class="text-gray-600 text-xs box-border fill-gray-600 leading-[17.142px] break-words text-nowrap">English</span>
                                                <img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-53.svg" alt="Icon" class="text-gray-600 box-border inline-block h-4 text-nowrap align-text-bottom w-4 ml-1" />
                                            </span>
                                        </span>
                                    </span>
                                </button>
                                <div class="absolute box-border break-words z-[999]">
                                    <div class="text-neutral-800 bg-white shadow-[rgba(209,217,224,0.5)_0px_0px_0px_1px,rgba(37,41,46,0.04)_0px_6px_12px_-3px,rgba(37,41,46,0.12)_0px_6px_18px_0px] box-border hidden flex-col min-w-48 break-words m-auto rounded-xl inset-0">
                                        <div class="text-sm box-border grow leading-[21px] break-words overflow-auto">
                                            <ul role="menu" class="box-border break-words p-2">
                                                <li role="none" class="relative box-border list-none break-words text-left rounded-md"><a href="" role="menuitem" class="relative items-start box-border grid [grid-template-areas:'leadingAction_leadingVisual_label_trailingVisual_trailingAction'] grid-cols-[min-content_min-content_minmax(0px,auto)_min-content_min-content] grid-rows-[min-content] break-words w-full px-2 py-1.5 rounded-md"><span class="relative box-border flex col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-5 break-words">
                                                            <div class="box-border shrink-0 break-words text-center w-4 mr-2"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-54.svg" alt="Icon" class="box-border inline-block h-4 align-text-bottom w-4" />
                                                            </div>
                                                            <span class="box-border block break-words">English</span>
                                                        </span>
                                                    </a>
                                                </li>
                                                <li role="none" class="relative box-border list-none break-words text-left rounded-md"><a href="" role="menuitem" class="relative items-start box-border grid [grid-template-areas:'leadingAction_leadingVisual_label_trailingVisual_trailingAction'] grid-cols-[min-content_min-content_minmax(0px,auto)_min-content_min-content] grid-rows-[min-content] break-words w-full px-2 py-1.5 rounded-md"><span class="relative box-border flex col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-5 break-words">
                                                            <div class="box-border shrink-0 break-words text-center w-4 mr-2"></div>
                                                            <span class="box-border block break-words">Português (Brasil)</span>
                                                        </span>
                                                    </a>
                                                </li>
                                                <li role="none" class="relative box-border list-none break-words text-left rounded-md"><a href="" role="menuitem" class="relative items-start box-border grid [grid-template-areas:'leadingAction_leadingVisual_label_trailingVisual_trailingAction'] grid-cols-[min-content_min-content_minmax(0px,auto)_min-content_min-content] grid-rows-[min-content] break-words w-full px-2 py-1.5 rounded-md"><span class="relative box-border flex col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-5 break-words">
                                                            <div class="box-border shrink-0 break-words text-center w-4 mr-2"></div>
                                                            <span class="box-border block break-words">Español (América Latina)</span>
                                                        </span>
                                                    </a>
                                                </li>
                                                <li role="none" class="relative box-border list-none break-words text-left rounded-md"><a href="" role="menuitem" class="relative items-start box-border grid [grid-template-areas:'leadingAction_leadingVisual_label_trailingVisual_trailingAction'] grid-cols-[min-content_min-content_minmax(0px,auto)_min-content_min-content] grid-rows-[min-content] break-words w-full px-2 py-1.5 rounded-md"><span class="relative box-border flex col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-5 break-words">
                                                            <div class="box-border shrink-0 break-words text-center w-4 mr-2"></div>
                                                            <span class="box-border block break-words">日本語</span>
                                                        </span>
                                                    </a>
                                                </li>
                                                <li role="none" class="relative box-border list-none break-words text-left rounded-md"><a href="" role="menuitem" class="relative items-start box-border grid [grid-template-areas:'leadingAction_leadingVisual_label_trailingVisual_trailingAction'] grid-cols-[min-content_min-content_minmax(0px,auto)_min-content_min-content] grid-rows-[min-content] break-words w-full px-2 py-1.5 rounded-md"><span class="relative box-border flex col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-5 break-words">
                                                            <div class="box-border shrink-0 break-words text-center w-4 mr-2"></div>
                                                            <span class="box-border block break-words">한국어</span>
                                                        </span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </experimental-action-menu>
                        </locale-selector>
                    </nav>
                </div>
            </div>
        </footer>
        <ghcc-consent class="fixed box-border block break-words z-[999999] left-0 bottom-0"></ghcc-consent>
        <fullstory-capture class="box-border block break-words"></fullstory-capture>
        <div class="relative bg-[linear-gradient(rgb(255,235,233),rgb(255,235,233))] box-border hidden ml-[-487px] break-words w-[974px] z-[2] border border-rose-400/40 mr-[3px] px-4 py-5 rounded-md border-solid top-[66px] inset-x-0 md:top-[72px]"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-55.svg" alt="Icon" class="text-red-600 box-border inline-block h-4 align-text-top w-4 mr-3" />
            <button type="button" aria-label="Dismiss error" class="text-black bg-transparent block float-right break-words text-center -mt-1"><img src="https://c.animaapp.com/me4dylbv3gyyed/assets/icon-56.svg" alt="Icon" class="text-red-600 box-border inline-block h-4 align-text-bottom w-4" />
            </button>

            You can’t perform that action at this time.
        </div>
        <template class="box-border break-words"></template>
        <div class="absolute box-border hidden break-words z-[100] bottom-0 inset-x-0 md:bottom-auto md:inset-x-auto">
            <div class="relative bg-white shadow-[rgba(37,41,46,0.04)_0px_6px_12px_-3px,rgba(37,41,46,0.12)_0px_6px_18px_0px] box-border min-w-0 break-words w-auto border border-gray-300 m-2 rounded-md border-solid left-auto md:left-[-9px] md:min-w-80 md:w-[360px] md:ml-0 md:mr-auto md:my-0 before:accent-auto before:border-t-gray-300 before:text-neutral-800 before:hidden before:text-sm before:not-italic before:normal-nums before:font-normal before:tracking-[normal] before:leading-[21px] before:list-outside before:list-disc before:break-words before:absolute before:text-start before:indent-[0px] before:normal-case before:visible before:border-b-transparent before:border-x-transparent before:border-separate before:border-8 before:border-solid before:left-6 before:-bottom-4 before:font-apple_system before:md:block after:accent-auto after:text-neutral-800 after:hidden after:text-sm after:not-italic after:normal-nums after:font-normal after:tracking-[normal] after:leading-[21px] after:list-outside after:list-disc after:break-words after:absolute after:text-start after:indent-[0px] after:normal-case after:visible after:ml-px after:border-t-white after:border-b-transparent after:border-x-transparent after:border-separate after:border-[7px] after:border-solid after:left-6 after:-bottom-3.5 after:font-apple_system after:md:block"></div>
        </div>
        <template class="box-border break-words"></template>
        <template class="box-border break-words"></template>
    </div>
    <div class="absolute box-border h-px w-px overflow-hidden -mt-1"></div>
    <div class="absolute box-border h-px w-px overflow-hidden -mt-1"></div>
</body>

</html>