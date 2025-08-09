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
                            'Mona Sans Fallback',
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
                            'Mona Sans Fallback',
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
                        <a href="/" aria-label="Homepage" class="box-border block order-2 break-words mr-0 md:mr-4"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-1.svg" alt="Icon" class="box-border inline-block h-8 align-text-bottom w-8" />
                        </a>
                        <div class="box-border gap-x-2 flex basis-[0%] grow justify-end min-h-[auto] min-w-[auto] order-2 break-words gap-y-2 text-right md:hidden md:min-h-0 md:min-w-0"><a href="/login?return_to=https%3A%2F%2Fgithub.com%2Freadme" class="text-sm font-medium items-center box-border flex h-8 justify-center leading-[14px] min-h-[auto] min-w-[auto] break-words text-nowrap border border-gray-300 px-3 py-1 rounded-md border-solid md:font-normal md:inline-flex md:min-h-0 md:min-w-0">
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
                                            <img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-2.svg" alt="Icon" class="text-neutral-800 text-xl font-semibold box-border h-4 leading-[30px] opacity-50 text-nowrap -rotate-90 align-text-bottom invisible w-4 ml-1 scale-[1.2] md:text-white md:text-base md:font-normal md:leading-6 md:transform-none md:visible" />
                                        </button>
                                    </li>
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><button type="button" class="text-neutral-800 text-xl font-semibold items-center bg-transparent flex justify-between leading-[30px] min-h-0 min-w-0 break-words text-center text-nowrap invisible w-full px-0 py-3 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:w-auto md:p-2">
                                            Solutions
                                            <img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-2.svg" alt="Icon" class="text-neutral-800 text-xl font-semibold box-border h-4 leading-[30px] opacity-50 text-nowrap -rotate-90 align-text-bottom invisible w-4 ml-1 scale-[1.2] md:text-white md:text-base md:font-normal md:leading-6 md:transform-none md:visible" />
                                        </button>
                                    </li>
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><button type="button" class="text-neutral-800 text-xl font-semibold items-center bg-transparent flex justify-between leading-[30px] min-h-0 min-w-0 break-words text-center text-nowrap invisible w-full px-0 py-3 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:w-auto md:p-2">
                                            Resources
                                            <img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-2.svg" alt="Icon" class="text-neutral-800 text-xl font-semibold box-border h-4 leading-[30px] opacity-50 text-nowrap -rotate-90 align-text-bottom invisible w-4 ml-1 scale-[1.2] md:text-white md:text-base md:font-normal md:leading-6 md:transform-none md:visible" />
                                        </button>
                                    </li>
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><button type="button" class="text-neutral-800 text-xl font-semibold items-center bg-transparent flex justify-between leading-[30px] min-h-0 min-w-0 break-words text-center text-nowrap invisible w-full px-0 py-3 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:w-auto md:p-2">
                                            Open Source
                                            <img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-2.svg" alt="Icon" class="text-neutral-800 text-xl font-semibold box-border h-4 leading-[30px] opacity-50 text-nowrap -rotate-90 align-text-bottom invisible w-4 ml-1 scale-[1.2] md:text-white md:text-base md:font-normal md:leading-6 md:transform-none md:visible" />
                                        </button>
                                    </li>
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><button type="button" class="text-neutral-800 text-xl font-semibold items-center bg-transparent flex justify-between leading-[30px] min-h-0 min-w-0 break-words text-center text-nowrap invisible w-full px-0 py-3 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:w-auto md:p-2">
                                            Enterprise
                                            <img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-2.svg" alt="Icon" class="text-neutral-800 text-xl font-semibold box-border h-4 leading-[30px] opacity-50 text-nowrap -rotate-90 align-text-bottom invisible w-4 ml-1 scale-[1.2] md:text-white md:text-base md:font-normal md:leading-6 md:transform-none md:visible" />
                                        </button>
                                    </li>
                                    <li class="relative items-center box-border block flex-wrap justify-between min-h-0 min-w-0 break-words text-left invisible md:flex md:flex-nowrap md:min-h-[auto] md:min-w-[auto] md:visible"><a href="https://github.com/pricing" class="text-neutral-800 text-xl font-semibold box-border block leading-[30px] min-h-0 min-w-0 break-words text-nowrap invisible px-0 py-4 rounded-md md:text-white md:text-base md:font-normal md:leading-6 md:min-h-[auto] md:min-w-[auto] md:visible md:p-2">Pricing</a>
                                    </li>
                                </ul>
                            </nav>
                            <div class="[align-items:normal] box-border flex flex-col justify-end break-words text-center invisible w-full ml-0 mt-4 md:items-center md:flex-row md:text-left md:visible md:ml-4 md:mt-0"><qbsearch-input class="box-border block max-w-none break-words text-center invisible w-full md:max-w-xs md:text-left md:visible md:w-8">
                                    <div class="relative items-center bg-gray-50 box-border flex h-10 break-words text-center invisible border border-gray-300/70 mb-4 rounded-md border-solid md:static md:bg-gray-700/80 md:h-8 md:text-left md:visible md:border-slate-500 md:mb-0"><button type="button" aria-label="Search or jump to…" placeholder="Search or jump to..." class="text-gray-600 text-sm items-center self-stretch bg-transparent flex basis-[0%] grow leading-5 break-words text-left text-nowrap align-middle invisible w-full overflow-hidden pl-2 pr-0 py-0 rounded-md md:text-white/80 md:visible md:pl-[7px]">
                                            <div class="text-gray-600 box-border break-words text-nowrap invisible mr-2 md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-16.svg" alt="Icon" class="box-border h-4 text-nowrap align-text-bottom invisible w-4 md:visible" />
                                            </div>
                                            <span class="text-gray-600 box-border block basis-[0%] grow min-h-[auto] min-w-[auto] break-words text-ellipsis text-nowrap invisible w-full overflow-hidden mr-auto pt-0.5 md:text-white/80 md:hidden md:min-h-0 md:min-w-0 md:visible">Search or jump to...</span>
                                            <div class="text-gray-600 box-border flex min-h-[auto] min-w-[auto] break-words text-nowrap invisible ml-2 md:text-white/80 md:hidden md:min-h-0 md:min-w-0 md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-17.svg" alt="Icon" class="text-gray-600 box-border h-5 text-nowrap invisible w-[22px] mr-1 md:text-white/80 md:visible" />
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
                                                                        <div class="items-center bg-white box-border gap-x-1 flex max-w-full min-h-8 break-words gap-y-1 text-center align-middle invisible border border-gray-300 mx-3 rounded-md border-solid md:text-left md:visible"><span class="text-gray-600 box-border block break-words text-center invisible ml-2 mr-1 my-1 md:text-left md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-18.svg" alt="Icon" class="box-border inline-block h-4 text-center align-text-bottom invisible w-4 md:text-left md:visible" />
                                                                            </span>
                                                                            <div class="relative items-center self-stretch box-border flex basis-[0%] grow break-words overflow-x-auto overflow-y-hidden text-center invisible md:text-left md:visible">
                                                                                <div class="absolute text-base box-border flex basis-[0%] grow leading-6 break-words text-center text-nowrap invisible md:text-sm md:leading-[21px] md:text-left md:visible"></div>
                                                                                <div class="self-stretch box-border break-words text-center invisible w-full md:text-left md:visible"><input name="query-builder-test" value="" type="text" role="combobox" class="relative text-transparent text-base bg-transparent shadow-[rgba(31,35,40,0.04)_0px_1px_0px_0px_inset] box-border caret-neutral-800 flex h-8 leading-[22.856px] min-w-full break-words invisible w-[300px] p-0 rounded-md md:text-sm md:leading-[19.999px] md:visible" />
                                                                                </div>
                                                                            </div>
                                                                            <span class="absolute box-border block h-px text-center invisible w-px overflow-hidden md:text-left md:visible">Clear</span>
                                                                            <button role="button" type="button" class="relative text-gray-600 font-medium content-center items-center bg-transparent gap-x-1 hidden h-8 justify-center min-w-max break-words gap-y-1 text-center invisible w-8 border mr-1 px-2 py-0 rounded-[3px] border-solid border-transparent md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-19.svg" alt="Icon" class="box-border flex h-4 align-text-bottom invisible w-4 md:visible" />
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
                                                                                        <li role="option" aria-label="Enterprise, jump to this explore page" class="relative bg-transparent box-border list-none break-words text-center invisible mx-2 rounded-md md:text-left md:visible"><a href="/enterprise?ref_loc=search" class="relative items-start box-border grid [grid-template-areas:'leadingVisual_label_trailingLabel'] grid-cols-[max-content_minmax(0px,auto)_max-content] grid-rows-[min-content] break-words text-left invisible w-full px-2 py-1.5 rounded-md md:visible"><span class="items-center box-border flex fill-gray-600 col-end-[leadingVisual] col-start-[leadingVisual] row-end-[leadingVisual] row-start-[leadingVisual] min-h-5 break-words invisible mr-2 md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-20.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                                                                </span>
                                                                                                <span class="box-border gap-x-1 flex flex-col col-end-[label] col-start-[label] row-end-[label] row-start-[label] break-words gap-y-1 invisible mr-2 md:visible"><span class="relative text-neutral-800 text-sm font-normal box-border block col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-[19.999px] break-words invisible md:visible"><span class="box-border break-words invisible md:visible">Enterprise</span>
                                                                                                    </span>
                                                                                                </span>
                                                                                                <span class="text-sm font-normal box-border block col-end-[trailingLabel] col-start-[trailingLabel] row-end-[trailingLabel] row-start-[trailingLabel] leading-[23.3324px] break-words invisible md:visible">Learn More</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li role="option" aria-label="Security, jump to this explore page" class="relative bg-transparent box-border list-none break-words text-center invisible mx-2 rounded-md md:text-left md:visible"><a href="/security?ref_loc=search" class="relative items-start box-border grid [grid-template-areas:'leadingVisual_label_trailingLabel'] grid-cols-[max-content_minmax(0px,auto)_max-content] grid-rows-[min-content] break-words text-left invisible w-full px-2 py-1.5 rounded-md md:visible"><span class="items-center box-border flex fill-gray-600 col-end-[leadingVisual] col-start-[leadingVisual] row-end-[leadingVisual] row-start-[leadingVisual] min-h-5 break-words invisible mr-2 md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-21.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                                                                </span>
                                                                                                <span class="box-border gap-x-1 flex flex-col col-end-[label] col-start-[label] row-end-[label] row-start-[label] break-words gap-y-1 invisible mr-2 md:visible"><span class="relative text-neutral-800 text-sm font-normal box-border block col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-[19.999px] break-words invisible md:visible"><span class="box-border break-words invisible md:visible">Security</span>
                                                                                                    </span>
                                                                                                </span>
                                                                                                <span class="text-sm font-normal box-border block col-end-[trailingLabel] col-start-[trailingLabel] row-end-[trailingLabel] row-start-[trailingLabel] leading-[23.3324px] break-words invisible md:visible">Learn More</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li role="option" aria-label="Copilot, jump to this explore page" class="relative bg-transparent box-border list-none break-words text-center invisible mx-2 rounded-md md:text-left md:visible"><a href="/features/copilot?ref_loc=search" class="relative items-start box-border grid [grid-template-areas:'leadingVisual_label_trailingLabel'] grid-cols-[max-content_minmax(0px,auto)_max-content] grid-rows-[min-content] break-words text-left invisible w-full px-2 py-1.5 rounded-md md:visible"><span class="items-center box-border flex fill-gray-600 col-end-[leadingVisual] col-start-[leadingVisual] row-end-[leadingVisual] row-start-[leadingVisual] min-h-5 break-words invisible mr-2 md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-22.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                                                                </span>
                                                                                                <span class="box-border gap-x-1 flex flex-col col-end-[label] col-start-[label] row-end-[label] row-start-[label] break-words gap-y-1 invisible mr-2 md:visible"><span class="relative text-neutral-800 text-sm font-normal box-border block col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-[19.999px] break-words invisible md:visible"><span class="box-border break-words invisible md:visible">Copilot</span>
                                                                                                    </span>
                                                                                                </span>
                                                                                                <span class="text-sm font-normal box-border block col-end-[trailingLabel] col-start-[trailingLabel] row-end-[trailingLabel] row-start-[trailingLabel] leading-[23.3324px] break-words invisible md:visible">Learn More</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li role="option" aria-label="Pricing, jump to this explore page" class="relative bg-transparent box-border list-none break-words text-center invisible mx-2 rounded-md md:text-left md:visible"><a href="/pricing?ref_loc=search" class="relative items-start box-border grid [grid-template-areas:'leadingVisual_label_trailingLabel'] grid-cols-[max-content_minmax(0px,auto)_max-content] grid-rows-[min-content] break-words text-left invisible w-full px-2 py-1.5 rounded-md md:visible"><span class="items-center box-border flex fill-gray-600 col-end-[leadingVisual] col-start-[leadingVisual] row-end-[leadingVisual] row-start-[leadingVisual] min-h-5 break-words invisible mr-2 md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-23.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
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
                                                                        <div class="text-red-600 text-xs font-semibold items-start box-border gap-x-1 hidden fill-red-600 leading-[15.9996px] break-words gap-y-1 text-center invisible md:text-left md:visible"><span class="items-center box-border flex fill-red-600 min-h-4 break-words text-center invisible md:text-left md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-24.svg" alt="Icon" class="box-border h-3 text-center align-text-bottom invisible w-3 md:text-left md:visible" />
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
                                                        <div class="box-border gap-x-2 flex break-words gap-y-2 text-center invisible md:text-left md:visible"><button aria-label="Close" type="button" class="relative text-gray-600 content-center self-start bg-transparent grid shrink-0 h-8 justify-center break-words text-center invisible w-8 border p-0 rounded-md border-solid border-transparent md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-25.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <scrollable-region class="box-border block break-words text-center invisible overflow-auto md:text-left md:visible">
                                                    <div class="text-sm box-border grow leading-[21px] break-words text-center invisible overflow-auto p-4 md:text-left md:visible">
                                                        <form class="box-border break-words text-center invisible md:text-left md:visible"><input type="hidden" name="authenticity_token" value="dyy/1RruVX7L3myo+cBAXbrcsqhWNwj27/+Hf+UB56jVwSLweQ/57i8c+m+QQy19ixmHPnisfUpL/tAWttXVlg==" class="text-black bg-transparent box-border hidden break-words invisible p-0 md:visible" />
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
                                                            <div class="box-border gap-x-2 flex break-words gap-y-2 text-center invisible md:text-left md:visible"><button aria-label="Close" type="button" class="relative text-gray-600 content-center self-start bg-transparent grid shrink-0 h-8 justify-center break-words text-center invisible w-8 border p-0 rounded-md border-solid border-transparent md:visible"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-25.svg" alt="Icon" class="box-border h-4 align-text-bottom invisible w-4 md:visible" />
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <scrollable-region class="box-border block break-words text-center invisible overflow-auto md:text-left md:visible">
                                                        <div class="text-sm box-border grow leading-[21px] break-words text-center invisible overflow-auto p-4 md:text-left md:visible">
                                                            <div class="box-border break-words text-center invisible md:text-left md:visible"></div>
                                                            <div class="box-border hidden break-words text-center invisible -my-4 md:text-left md:visible">
                                                                <form class="box-border break-words text-center invisible md:text-left md:visible"><input type="hidden" name="authenticity_token" value="dXlboq9Wz60yMd5Y6n0O6qYQ/eGNh6UAEKNKVrjXip+HVDh0IJRTcJ4JaBYVn7S/NXxLvxVRYEigF/lOOAarIA==" class="text-black bg-transparent box-border hidden break-words invisible p-0 md:visible" />
                                                                    <div class="box-border break-words text-center invisible md:text-left md:visible"></div>
                                                                    <input type="hidden" name="custom_scope_id" class="text-black bg-transparent box-border hidden break-words invisible p-0 md:visible" />
                                                                    <div class="box-border break-words text-center invisible my-[15px] md:text-left md:visible"><label class="font-semibold box-border break-words text-center invisible md:text-left md:visible">Name</label>
                                                                        <auto-check src="/search/custom_scopes/check_name" class="box-border break-words text-center invisible md:text-left md:visible"><input type="text" name="custom_scope_name" placeholder="github-ruby" class="bg-slate-50 bg-no-repeat shadow-[rgba(31,35,40,0.04)_0px_1px_0px_0px_inset] box-border leading-5 max-w-full break-words align-middle invisible w-[440px] border border-gray-300 bg-[position:calc(100%_-_8px)_50%] mr-[5px] px-3 py-[5px] rounded-md border-solid md:visible" />
                                                                            <input type="hidden" value="4dBcSZnrVqc58GJwstSvNbbIqc59U7XGOY7HvVWD7837fhYhz//5nqCNWDfLirxk7wjcebofw7233abdowayKw==" class="text-black bg-transparent box-border hidden break-words invisible p-0 md:visible" />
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
                                <div class="relative box-border break-words text-center invisible mr-0 md:text-left md:visible md:mr-3"><a href="/login?return_to=https%3A%2F%2Fgithub.com%2Freadme" class="text-sm font-semibold items-center bg-zinc-800 box-border hidden shrink-0 h-8 justify-center leading-[14px] break-words text-center text-nowrap invisible border border-zinc-800 ml-3 px-3 py-1 rounded-md border-solid md:font-normal md:bg-transparent md:inline-flex md:text-left md:visible md:border-0 md:border-none md:border-white">
                                        Sign in
                                    </a>
                                </div>
                                <a href="/signup?ref_cta=Sign+up&ref_loc=header+logged+out&ref_page=%2Freadme&source=header" class="text-base font-semibold items-center bg-zinc-800 box-border flex shrink-0 h-10 justify-center leading-4 break-words text-center text-nowrap invisible border border-zinc-800 px-3 py-1 rounded-md border-solid md:text-sm md:font-normal md:bg-transparent md:h-8 md:leading-[14px] md:text-left md:visible md:border-gray-300">
                                    Sign up
                                </a>
                                <button type="button" class="absolute text-black block h-px text-center invisible w-px overflow-hidden p-0 md:hidden md:visible">Resetting focus</button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <div class="relative bg-white bg-[linear-gradient(rgb(255,248,197),rgb(255,248,197))] box-border hidden break-words z-[2] border-yellow-500/40 -mt-px px-4 py-5 border-b border-t border-solid top-[66px] inset-x-0 md:top-[72px]"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-26.svg" alt="Icon" class="text-yellow-700 box-border inline-block h-4 align-text-bottom w-4 mr-3" />
                <span class="box-border hidden break-words">You signed in with another tab or window. <a href="" class="text-blue-600 box-border break-words underline underline-offset-[3.2px]">Reload</a>
                    to refresh your session.</span>
                <span class="box-border hidden break-words">You signed out in another tab or window. <a href="" class="text-blue-600 box-border break-words underline underline-offset-[3.2px]">Reload</a>
                    to refresh your session.</span>
                <span class="box-border hidden break-words">You switched accounts on another tab or window. <a href="" class="text-blue-600 box-border break-words underline underline-offset-[3.2px]">Reload</a>
                    to refresh your session.</span>
                <button type="button" class="relative text-gray-600 font-medium content-center items-center bg-transparent gap-x-1 grid float-right h-8 justify-center min-w-max break-words gap-y-1 text-center w-8 -mt-1 p-0 rounded-md"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-27.svg" alt="Icon" class="text-yellow-700 box-border flex h-4 align-text-bottom w-4" />
                </button>
            </div>
        </div>
        <div class="box-border break-words"><template class="box-border break-words"></template>
        </div>
        <div class="box-border break-words">
            <main class="box-border break-words font-mona_sans">
                <div class="box-border break-words">
                    <div class="box-border break-words w-full overflow-hidden">
                        <div class="relative box-border break-words w-full overflow-hidden pt-32 pb-20 md:pb-32">
                            <div class="absolute bg-neutral-900 bg-[url('https://github.githubassets.com/assets/readme-bg-pattern-5d0f06c216be.png')] box-border break-words inset-0"></div>
                            <div class="box-border max-w-[1540px] break-words mx-auto px-6 md:px-10">
                                <div class="relative items-center box-border flex justify-between break-words w-full py-0 md:pt-6 md:pb-2"><a href="/readme" aria-label="ReadME Project Homepage" class="text-white/70 box-border block break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-28.svg" alt="Icon" class="box-border h-[50px] w-[132px]" />
                                    </a>
                                    <button type="button" aria-label="Open ReadME Project Menu" class="text-white/70 bg-transparent block break-words text-center text-nowrap p-0">
                                        <div class="items-center box-border flex break-words text-nowrap"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-29.svg" alt="Icon" class="box-border h-5 text-nowrap align-text-bottom w-5 scale-[0.8px]" />
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="relative box-border block max-w-[1540px] break-words w-full mx-auto px-6 md:flex md:px-10">
                            <div class="box-border min-h-0 min-w-0 break-words text-center w-auto -mt-10 md:min-h-[auto] md:min-w-[auto] md:w-[58.3333%]">
                                <div class="box-border break-words mt-0 md:-mt-10">
                                    <figure class="[mask-image:url('https://github.githubassets.com/assets/mask-thumbnail-1-6a3ed9fc3f5d.svg')] relative box-border [mask-repeat:no-repeat] [mask-size:contain] break-words overflow-hidden [mask-position:50%] after:accent-auto after:bg-[url('https://github.githubassets.com/assets/gradient-mesh-ddb3d075b57b.jpg')] after:bg-no-repeat after:bg-cover after:text-neutral-800 after:block after:text-sm after:not-italic after:normal-nums after:font-normal after:tracking-[normal] after:leading-[21px] after:list-outside after:list-disc after:mix-blend-hard-light after:opacity-0 after:break-words after:absolute after:text-center after:indent-[0px] after:normal-case after:visible after:z-[2] after:border-separate after:inset-0 after:font-mona_sans after:md:hue-rotate-[0.809081deg] after:md:opacity-70">
                                        <picture class="box-border break-words"><img alt="" src="https://images.ctfassets.net/s5uo95nf6njh/2aJ5GA3J4vBXLb79ZAst2H/a09e72619ddca5e194a55f729314dd24/AccessibilityIllustration.jpg?w=1200&fm=jpg" class="aspect-[auto_1200_/_1400] box-border break-words translate-y-[22.0883px] w-full scale-[0.961721px] md:scale-[1.03px]" />
                                        </picture>
                                    </figure>
                                </div>
                                <div class="box-border break-words py-10">
                                    <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                        Featured Article
                                    </p>
                                    <a href="/readme/featured/nvda-coding-accessibility-software-blind" class="text-zinc-800 box-border block break-words">
                                        <h3 class="text-[52px] box-border tracking-[-1.3px] leading-[57.2px] break-words mb-4 font-blimone md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]"><span class="text-[52px] bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-1.3px] leading-[57.2px] break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]">Coding accessibility: Software by the blind, for the blind</span>
                                        </h3>
                                    </a>
                                    <p class="text-xl box-border leading-7 break-words md:text-2xl md:leading-8">
                                        The NVDA screen reader has helped empower a new generation of blind and low-vision developers
                                    </p>
                                </div>
                            </div>
                            <div class="border-b-neutral-800 border-l-neutral-800 border-r-neutral-800 border-t-neutral-800 box-border min-h-0 min-w-0 break-words w-auto ml-0 border-l-0 md:border-l-gray-300 md:min-h-[auto] md:min-w-[auto] md:w-[41.6667%] md:ml-10 md:border-l">
                                <div class="items-center border-b-neutral-800 border-l-neutral-800 border-r-neutral-800 border-t-gray-300 box-border flex flex-row-reverse break-words mb-6 pl-0 pt-6 border-t md:items-start md:mb-12 md:pl-10 md:pt-8">
                                    <div class="relative box-border break-words w-[33.3333%] pl-4 md:pl-6">
                                        <div class="relative box-border opacity-[0.001] break-words translate-y-[23.04px] scale-[0.96px] md:opacity-100 md:transform-none">
                                            <div class="relative box-border break-words">
                                                <figure class="[mask-image:-webkit-radial-gradient(center,rgb(255,255,255),rgb(0,0,0))] relative box-border h-0 break-words overflow-hidden pb-[100%] rounded-full">
                                                    <picture class="box-border break-words"><img alt="" src="https://images.ctfassets.net/s5uo95nf6njh/9MBUXeNZV29Ix5IfPQ8rN/7f173d6cd8b536e9cba79bf8343a5cd1/Hero_art.jpg?w=360&fm=jpg" class="absolute aspect-[auto_360_/_420] box-border break-words w-full" />
                                                    </picture>
                                                </figure>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="box-border break-words w-[66.6667%]">
                                        <p class="text-gray-600 box-border leading-5 break-words uppercase mb-2 font-ui_monospace">

                                            Featured Article
                                        </p>
                                        <a href="/readme/featured/disability-creativity" class="relative text-zinc-800 box-border block break-words">
                                            <h3 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"> Coding accessibility: Disability as catalyst for creativity</span>
                                            </h3>
                                        </a>
                                        <p class="text-base box-border hidden leading-6 break-words mb-2.5 md:block">
                                            Faced with accessibility barriers, developer Paul Chiou turns obstacles into innovative solutions.
                                        </p>
                                    </div>
                                </div>
                                <div class="items-center border-b-neutral-800 border-l-neutral-800 border-r-neutral-800 border-t-gray-300 box-border flex flex-row-reverse break-words mb-6 pl-0 pt-6 border-t md:items-start md:mb-12 md:pl-10 md:pt-8">
                                    <div class="relative box-border break-words w-[33.3333%] pl-4 md:pl-6"></div>
                                    <div class="box-border break-words w-[66.6667%]">
                                        <p class="text-gray-600 box-border leading-5 break-words uppercase mb-2 font-ui_monospace">

                                            Annalu Waller
                                        </p>
                                        <a href="/readme/stories/annalu-waller" class="relative text-zinc-800 box-border block break-words">
                                            <h3 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">Champion accessibility to unleash untapped potential</span>
                                            </h3>
                                        </a>
                                        <p class="text-base box-border hidden leading-6 break-words mb-2.5 md:block">
                                            Dr. Annalu Waller on the intricate, interdependent network of support that shapes our lives.
                                        </p>
                                    </div>
                                </div>
                                <div class="items-center border-b-neutral-800 border-l-neutral-800 border-r-neutral-800 border-t-gray-300 box-border flex flex-row-reverse break-words mb-6 pl-0 pt-6 border-t md:items-start md:mb-12 md:pl-10 md:pt-8">
                                    <div class="relative box-border break-words w-[33.3333%] pl-4 md:pl-6"></div>
                                    <div class="box-border break-words w-[66.6667%]">
                                        <p class="text-gray-600 box-border leading-5 break-words uppercase mb-2 font-ui_monospace">

                                            Featured Article
                                        </p>
                                        <a href="/readme/featured/open-source-aac" class="relative text-zinc-800 box-border block break-words">
                                            <h3 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">Coding accessibility: How Della found her voice with open source AAC</span>
                                            </h3>
                                        </a>
                                        <p class="text-base box-border hidden leading-6 break-words mb-2.5 md:block">
                                            When proprietary apps failed, Della’s brother built an app that incorporated her needs and feedback into the design.
                                        </p>
                                    </div>
                                </div>
                                <div class="items-center border-b-neutral-800 border-l-neutral-800 border-r-neutral-800 border-t-gray-300 box-border flex flex-row-reverse break-words mb-6 pl-0 pt-6 border-t md:items-start md:mb-12 md:pl-10 md:pt-8">
                                    <div class="relative box-border break-words w-[33.3333%] pl-4 md:pl-6"></div>
                                    <div class="box-border break-words w-[66.6667%]">
                                        <p class="text-gray-600 box-border leading-5 break-words uppercase mb-2 font-ui_monospace">

                                            Featured Article
                                        </p>
                                        <a href="/readme/featured/accessibility-artificial-intelligence" class="relative text-zinc-800 box-border block break-words">
                                            <h3 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">Coding accessibility: Building autonomy with AI</span>
                                            </h3>
                                        </a>
                                        <p class="text-base box-border hidden leading-6 break-words mb-2.5 md:block">
                                            After bringing Braille to the digital world and creating the first screen reader for the web, Dr. Asakawa is now working on an AI-enabled suitcase to help blind people navigate the world independently.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-border break-words">
                            <div class="fixed bg-slate-50 box-border break-words translate-y-[-100.0%] w-full z-[2] left-0 top-0">
                                <div class="items-center box-border flex justify-between break-words px-4 py-6 md:pl-16 md:pr-10 md:py-8"><a href="/readme" class="text-indigo-500 text-base items-center box-border flex leading-6 break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-30.svg" alt="Icon" class="box-border h-7 w-[66px]" />
                                        The ReadME Project</a>
                                    <button aria-label="Open ReadME Project Menu" type="button" class="text-blue-600 bg-transparent block break-words text-center text-nowrap p-0">
                                        <div class="items-center box-border flex break-words text-nowrap"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-31.svg" alt="Icon" class="box-border h-5 text-nowrap align-text-bottom w-5 scale-[0.8px]" />
                                        </div>
                                    </button>
                                </div>
                            </div>
                            <div class="bg-indigo-500 box-border break-words my-8 py-10 md:my-20 md:py-20">
                                <div class="text-white box-border max-w-[1540px] break-words mx-auto px-6 md:px-10">
                                    <div class="box-border block break-words mx-0 md:flex md:-mx-6">
                                        <p class="text-2xl box-border tracking-[-0.6px] leading-[30px] min-h-0 min-w-0 break-words w-auto mt-0 mb-10 px-0 font-hubot_sans md:text-[25.6px] md:tracking-[-0.64px] md:leading-8 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:mt-2 md:mb-0 md:px-6">
                                            The ReadME Project amplifies the voices of the developer community by telling stories about:
                                        </p>
                                        <ul class="text-[52px] box-border tracking-[-1.3px] leading-[65px] list-none min-h-0 min-w-0 break-words w-auto px-0 font-blimone md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px] md:min-h-[auto] md:min-w-[auto] md:w-9/12 md:px-6">
                                            <li class="text-[52px] box-border tracking-[-1.3px] leading-[65px] break-words text-left md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px]"><a href="/readme/topics/artificial-intelligence" class="text-[52px] box-border inline-block tracking-[-1.3px] leading-[65px] outline-green-300 break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px]"><span class="relative text-[52px] shadow-[rgb(109,219,144)_0px_-1.56px_0px_0px_inset] box-border tracking-[-1.3px] leading-[65px] break-words z-[1] md:text-[57.6px] md:shadow-[rgb(109,219,144)_0px_-1.728px_0px_0px_inset] md:tracking-[-1.44px] md:leading-[72px]">AI</span>
                                                </a>
                                                ,
                                            </li>
                                            <li class="text-[52px] box-border tracking-[-1.3px] leading-[65px] break-words text-left md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px]"><a href="/readme/topics/application-security" class="text-[52px] box-border inline-block tracking-[-1.3px] leading-[65px] outline-green-300 break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px]"><span class="relative text-[52px] shadow-[rgb(109,219,144)_0px_-1.56px_0px_0px_inset] box-border tracking-[-1.3px] leading-[65px] break-words z-[1] md:text-[57.6px] md:shadow-[rgb(109,219,144)_0px_-1.728px_0px_0px_inset] md:tracking-[-1.44px] md:leading-[72px]">Application Security</span>
                                                </a>
                                                ,
                                            </li>
                                            <li class="text-[52px] box-border tracking-[-1.3px] leading-[65px] break-words text-left md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px]"><a href="/readme/topics/career-development" class="text-[52px] box-border inline-block tracking-[-1.3px] leading-[65px] outline-green-300 break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px]"><span class="relative text-[52px] shadow-[rgb(109,219,144)_0px_-1.56px_0px_0px_inset] box-border tracking-[-1.3px] leading-[65px] break-words z-[1] md:text-[57.6px] md:shadow-[rgb(109,219,144)_0px_-1.728px_0px_0px_inset] md:tracking-[-1.44px] md:leading-[72px]">Career Development</span>
                                                </a>
                                                ,
                                            </li>
                                            <li class="text-[52px] box-border tracking-[-1.3px] leading-[65px] break-words text-left md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px]"><a href="/readme/topics/devops-automation" class="text-[52px] box-border inline-block tracking-[-1.3px] leading-[65px] outline-green-300 break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px]"><span class="relative text-[52px] shadow-[rgb(109,219,144)_0px_-1.56px_0px_0px_inset] box-border tracking-[-1.3px] leading-[65px] break-words z-[1] md:text-[57.6px] md:shadow-[rgb(109,219,144)_0px_-1.728px_0px_0px_inset] md:tracking-[-1.44px] md:leading-[72px]">DevOps &amp; Automation</span>
                                                </a>
                                                ,
                                            </li>
                                            <li class="text-[52px] box-border tracking-[-1.3px] leading-[65px] break-words text-left md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px]">and <a href="/readme/topics" class="text-[52px] box-border tracking-[-1.3px] leading-[65px] outline-green-300 break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[72px]"><span class="relative text-[52px] shadow-[rgb(109,219,144)_0px_-1.56px_0px_0px_inset] box-border tracking-[-1.3px] leading-[65px] break-words z-[1] md:text-[57.6px] md:shadow-[rgb(109,219,144)_0px_-1.728px_0px_0px_inset] md:tracking-[-1.44px] md:leading-[72px]">more topics</span>
                                                </a>
                                                .</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="box-border max-w-[1540px] break-words mx-auto px-6 md:px-10">
                                <div class="box-border block flex-wrap break-words mx-0 md:flex md:-mx-6">
                                    <div class="box-border min-h-0 min-w-0 break-words w-auto mb-16 px-0 md:min-h-[auto] md:min-w-[auto] md:w-6/12 md:px-6">
                                        <div class="relative box-border break-words mb-6"></div>
                                        <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                            THE README PODCAST // EPISODE 31
                                        </p>
                                        <a href="/readme/podcast/code-and-community" class="text-zinc-800 box-border block break-words">
                                            <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">Bridging code and community</span>
                                            </h3>
                                        </a>
                                        <p class="text-base box-border leading-6 break-words">
                                            Navigating open source in a regulated environment, the crucial role of non-code contributions to open source success, and lessons from scaling projects like Kubernetes.
                                        </p>
                                    </div>
                                    <div class="box-border min-h-0 min-w-0 break-words w-auto mb-16 px-0 md:min-h-[auto] md:min-w-[auto] md:w-6/12 md:px-6">
                                        <div class="relative box-border break-words mb-6"></div>
                                        <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                            THE README PODCAST // EPISODE 33
                                        </p>
                                        <a href="/readme/podcast/powering-public-goods" class="text-zinc-800 box-border block break-words">
                                            <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">Powering public goods</span>
                                            </h3>
                                        </a>
                                        <p class="text-base box-border leading-6 break-words">
                                            Exploring developer happiness through the vibrant Laravel community and the impact of digital public goods on open source, AI models, Wikipedia, and more.
                                        </p>
                                    </div>
                                </div>
                                <div class="box-border block flex-wrap break-words mx-0 md:flex md:-mx-6">
                                    <div class="box-border min-h-0 min-w-0 break-words w-auto mb-16 px-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:px-6">
                                        <div class="relative box-border break-words mb-6"></div>
                                        <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                            Anton Mirhorodchenko
                                        </p>
                                        <a href="/readme/guides/coding-generative-ai" class="text-zinc-800 box-border block break-words">
                                            <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">Harness the power of generative AI for software development</span>
                                            </h3>
                                        </a>
                                        <p class="text-base box-border leading-6 break-words">
                                            Tools like GitHub Copilot and ChatGPT can change the way you build software.
                                        </p>
                                    </div>
                                    <div class="box-border min-h-0 min-w-0 break-words w-auto mb-16 px-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:px-6">
                                        <div class="relative box-border break-words mb-6"></div>
                                        <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                            Aaron Francis // PlanetScale
                                        </p>
                                        <a href="/readme/guides/finish-your-projects" class="text-zinc-800 box-border block break-words">
                                            <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">Finish your projects</span>
                                            </h3>
                                        </a>
                                        <p class="text-base box-border leading-6 break-words">
                                            Don’t let fear, or that last 10%, hold you back.
                                        </p>
                                    </div>
                                    <div class="box-border min-h-0 min-w-0 break-words w-auto mb-16 px-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:px-6">
                                        <div class="relative box-border break-words mb-6"></div>
                                        <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                            Cassidy Williams // Contenda
                                        </p>
                                        <a href="/readme/guides/first-job-in-tech" class="text-zinc-800 box-border block break-words">
                                            <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">Get your first software developer job</span>
                                            </h3>
                                        </a>
                                        <p class="text-base box-border leading-6 break-words">
                                            Tips, tricks, and general advice for how to get in the door in tech.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="box-border max-w-[1540px] break-words mx-auto px-6 md:px-10">
                                <div class="border-b-neutral-800 border-l-neutral-800 border-r-neutral-800 border-t-gray-300 box-border break-words pt-20 border-t">
                                    <blockquote class="relative text-[32px] bg-clip-text bg-[linear-gradient(90deg,rgb(73,105,237),rgb(59,216,109))] box-border tracking-[-1.28px] leading-10 break-words text-center w-auto ml-0 font-hubot_sans md:text-[38.4px] md:tracking-[-1.536px] md:leading-[48px] md:text-right md:w-[91.6667%] md:ml-[8.33333%] before:accent-auto before:bg-clip-text before:bg-slate-50 before:text-neutral-800 before:block before:text-[256px] before:not-italic before:normal-nums before:font-bold before:tracking-[-1.28px] before:leading-[256px] before:list-outside before:list-disc before:break-words before:absolute before:text-center before:indent-[0px] before:normal-case before:translate-x-[-58.5px] before:translate-y-[-102.4px] before:visible before:z-[-1] before:border-separate before:left-2/4 before:top-0 before:font-hubot_sans before:md:text-[307.2px] before:md:tracking-[-1.536px] before:md:leading-[307.2px] before:md:text-right before:md:translate-y-[-92.16px] before:md:left-0"><a href="/readme/stories/annalu-waller" class="text-zinc-800 text-[32px] box-border tracking-[-1.28px] leading-10 break-words text-center md:text-[38.4px] md:tracking-[-1.536px] md:leading-[48px] md:text-right"><span class="text-[32px] bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(79,128,249)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-1.28px] leading-10 break-words text-center md:text-[38.4px] md:tracking-[-1.536px] md:leading-[48px] md:text-right">We all have the potential to become who we&#39;re meant to be, even when societal and socioeconomic challenges get in our way.</span>
                                        </a>
                                    </blockquote>
                                    <div class="items-center box-border flex flex-col break-words mt-10 md:flex-row-reverse">
                                        <div class="relative box-border max-w-[120px] break-words w-[33.3333%] ml-0 mb-6 md:w-[16.6667%] md:ml-6 md:mb-0"></div>
                                        <div class="box-border break-words text-center w-full md:text-right md:w-[83.3333%]"><a href="/readme/stories/annalu-waller" class="relative text-zinc-800 box-border block break-words text-center md:text-right">
                                                <h3 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words text-center mb-4 font-hubot_sans md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:text-right"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.6px] leading-[26.4px] break-words text-center md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:text-right">Champion accessibility to unleash untapped potential</span>
                                                </h3>
                                            </a>
                                            <p class="text-gray-600 box-border leading-5 break-words text-center uppercase mb-2 font-ui_monospace md:text-right">
                                                Annalu Waller
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-border break-words py-8 md:py-16">
                                <div class="box-border max-w-[1540px] break-words mt-8 mb-10 mx-auto px-6 md:mt-10 md:mb-16 md:px-10">
                                    <div class="box-border block justify-between break-words border-neutral-900 border-t md:flex">
                                        <h2 class="text-4xl box-border inline-block tracking-[-0.9px] leading-[39.6px] min-h-0 min-w-0 break-words uppercase border-neutral-800 pt-4 border-t-[16px] font-blimone md:text-5xl md:block md:tracking-[-1.2px] md:leading-[52.8px] md:min-h-[auto] md:min-w-[auto] md:pt-6">
                                            The ReadMe Podcast
                                        </h2>
                                        <a href="/readme/podcast" class="text-indigo-500 text-base font-semibold box-border block tracking-[0.8px] leading-6 min-h-0 min-w-0 break-words text-center uppercase py-4 md:min-h-[auto] md:min-w-[auto]">
                                            See all The ReadMe Podcast <img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-36.svg" alt="Icon" class="box-border inline-block h-4 align-text-bottom w-4" />
                                            <span class="absolute box-border block h-px w-px overflow-hidden"> stories from The ReadMe Podcast</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="box-border max-w-[1540px] break-words mx-auto px-6 md:px-10">
                                    <div class="[align-items:normal] box-border block break-words mb-16 md:items-center md:flex">
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto pl-0 md:min-h-[auto] md:min-w-[auto] md:w-[58.3333%] md:pl-16">
                                            <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                                THE README PODCAST // EPISODE 32
                                            </p>
                                            <a href="/readme/podcast/decoding-conventions" class="text-zinc-800 box-border block break-words">
                                                <h3 class="text-[52px] box-border tracking-[-1.3px] leading-[57.2px] break-words mb-4 font-blimone md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]"><span class="text-[52px] bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-1.3px] leading-[57.2px] break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]">(De)coding conventions</span>
                                                </h3>
                                            </a>
                                            <p class="text-xl box-border leading-7 break-words md:text-2xl md:leading-8">
                                                The evolution of TypeScript and the future of coding conventions, AI’s role in improving accessibility, and practical advice on encouraging non-code contributions.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="[align-items:normal] box-border block flex-row-reverse break-words mb-16 md:items-center md:flex">
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto pr-0 md:min-h-[auto] md:min-w-[auto] md:w-[58.3333%] md:pr-16">
                                            <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                                THE README PODCAST // EPISODE 30
                                            </p>
                                            <a href="/readme/podcast/kelsey-hightower" class="text-zinc-800 box-border block break-words">
                                                <h3 class="text-[52px] box-border tracking-[-1.3px] leading-[57.2px] break-words mb-4 font-blimone md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]"><span class="text-[52px] bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-1.3px] leading-[57.2px] break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]">Kelsey Hightower—Present</span>
                                                </h3>
                                            </a>
                                            <p class="text-xl box-border leading-7 break-words md:text-2xl md:leading-8">
                                                Kelsey shares his origin story, insights on the future of Kubernetes, and advice on making complicated technology easier to understand.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-border break-words py-8 md:py-16">
                                <div class="box-border max-w-[1540px] break-words mt-8 mb-10 mx-auto px-6 md:mt-10 md:mb-16 md:px-10">
                                    <div class="box-border block justify-between break-words border-neutral-900 border-t md:flex">
                                        <h2 class="text-4xl box-border inline-block tracking-[-0.9px] leading-[39.6px] min-h-0 min-w-0 break-words uppercase border-neutral-800 pt-4 border-t-[16px] font-blimone md:text-5xl md:block md:tracking-[-1.2px] md:leading-[52.8px] md:min-h-[auto] md:min-w-[auto] md:pt-6">
                                            Featured Articles
                                        </h2>
                                        <a href="/readme/featured" class="text-indigo-500 text-base font-semibold box-border block tracking-[0.8px] leading-6 min-h-0 min-w-0 break-words text-center uppercase py-4 md:min-h-[auto] md:min-w-[auto]">
                                            See all Featured Articles <img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-36.svg" alt="Icon" class="box-border inline-block h-4 align-text-bottom w-4" />
                                            <span class="absolute box-border block h-px w-px overflow-hidden"> stories from Featured Articles</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="box-border max-w-[1540px] break-words mx-auto px-6 md:px-10">
                                    <div class="box-border block flex-row-reverse break-words md:flex">
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto z-[1] ml-0 my-0 md:ml-[-25%] md:min-h-[auto] md:min-w-[auto] md:w-[41.6667%] md:-mt-10 md:mb-10"></div>
                                        <div class="relative items-center bg-neutral-900 bg-[url('https://github.githubassets.com/assets/readme-bg-pattern-5d0f06c216be.png')] box-border flex min-h-0 min-w-0 break-words w-auto md:min-h-[auto] md:min-w-[auto] md:w-[83.3333%]">
                                            <div class="relative box-border break-words w-auto p-6 md:w-[66.6667%] md:pl-10">
                                                <h3 class="text-[52px] box-border tracking-[-1.3px] leading-[57.2px] break-words pb-1 font-blimone md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]"><a href="/readme/featured/laravel-community" class="text-white text-[52px] box-border tracking-[-1.3px] leading-[57.2px] break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]"><span class="text-[52px] bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-1.3px] leading-[57.2px] break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]">Is Laravel the happiest developer community on the planet?</span>
                                                    </a>
                                                </h3>
                                                <p class="text-white text-base box-border leading-6 break-words mt-8 mb-2.5 md:text-xl md:leading-7">How the PHP framework maintains a perpetual honeymoon period.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-border break-words py-8 md:py-16">
                                <div class="box-border max-w-[1540px] break-words mt-8 mb-10 mx-auto px-6 md:mt-10 md:mb-16 md:px-10">
                                    <div class="box-border block justify-between break-words border-neutral-900 border-t md:flex">
                                        <h2 class="text-4xl box-border inline-block tracking-[-0.9px] leading-[39.6px] min-h-0 min-w-0 break-words uppercase border-neutral-800 pt-4 border-t-[16px] font-blimone md:text-5xl md:block md:tracking-[-1.2px] md:leading-[52.8px] md:min-h-[auto] md:min-w-[auto] md:pt-6">
                                            Developer Stories
                                        </h2>
                                        <a href="/readme/stories" class="text-indigo-500 text-base font-semibold box-border block tracking-[0.8px] leading-6 min-h-0 min-w-0 break-words text-center uppercase py-4 md:min-h-[auto] md:min-w-[auto]">
                                            See all Developer Stories <img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-36.svg" alt="Icon" class="box-border inline-block h-4 align-text-bottom w-4" />
                                            <span class="absolute box-border block h-px w-px overflow-hidden"> stories from Developer Stories</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="box-border max-w-[1540px] break-words -mb-16 mx-auto px-6 md:-mb-24 md:px-10">
                                    <div class="box-border break-words mb-16">
                                        <div class="relative box-border break-words mb-6"></div>
                                        <div class="relative bg-white box-border break-words w-auto mt-0 pr-0 pt-0 md:w-9/12 md:-mt-20 md:pr-10 md:pt-10">
                                            <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                                Anton Mirhorodchenko
                                            </p>
                                            <a href="/readme/stories/anton-mirhorodchenko" class="text-zinc-800 box-border block break-words">
                                                <h3 class="text-[52px] box-border tracking-[-1.3px] leading-[57.2px] break-words mb-4 font-blimone md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]"><span class="text-[52px] bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-1.3px] leading-[57.2px] break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]">Realizing potential with AI</span>
                                                </h3>
                                            </a>
                                            <p class="text-xl box-border leading-7 break-words md:text-2xl md:leading-8">
                                                Anton uses AI to write code and tackle more projects.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="items-center border-b-neutral-800 border-l-neutral-800 border-r-neutral-800 border-t-neutral-800 box-border block flex-row-reverse break-words mb-16 pt-0 border-t-0 md:items-start md:border-t-gray-300 md:flex md:pt-8 md:border-t">
                                        <div class="relative box-border min-h-0 min-w-0 break-words w-auto ml-0 mb-6 pl-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:ml-[8.33333%] md:pl-6"></div>
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto md:min-h-[auto] md:min-w-[auto] md:w-[58.3333%]">
                                            <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                                Kyler Middleton
                                            </p>
                                            <a href="/readme/stories/kyler-middleton" class="text-zinc-800 box-border block break-words">
                                                <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">From fixing computers on farms to democratizing DevOps</span>
                                                </h3>
                                            </a>
                                            <p class="text-base box-border leading-6 break-words">
                                                Kyler discusses her path from rural tech repair jobs to revolutionizing tech education.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="items-center border-b-neutral-800 border-l-neutral-800 border-r-neutral-800 border-t-neutral-800 box-border block flex-row-reverse break-words mb-16 pt-0 border-t-0 md:items-start md:border-t-gray-300 md:flex md:pt-8 md:border-t">
                                        <div class="relative box-border min-h-0 min-w-0 break-words w-auto ml-0 mb-6 pl-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:ml-[8.33333%] md:pl-6"></div>
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto md:min-h-[auto] md:min-w-[auto] md:w-[58.3333%]">
                                            <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                                Aaron Gustafson
                                            </p>
                                            <a href="/readme/stories/aaron-gustafson" class="text-zinc-800 box-border block break-words">
                                                <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">Advancing inclusion with progressive enhancement</span>
                                                </h3>
                                            </a>
                                            <p class="text-base box-border leading-6 break-words">
                                                Aaron’s journey towards progressive enhancement and inclusive design.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="items-center border-b-neutral-800 border-l-neutral-800 border-r-neutral-800 border-t-neutral-800 box-border block flex-row-reverse break-words mb-16 pt-0 border-t-0 md:items-start md:border-t-gray-300 md:flex md:pt-8 md:border-t">
                                        <div class="relative box-border min-h-0 min-w-0 break-words w-auto ml-0 mb-6 pl-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:ml-[8.33333%] md:pl-6"></div>
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto md:min-h-[auto] md:min-w-[auto] md:w-[58.3333%]">
                                            <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                                Ruth Ikegah
                                            </p>
                                            <a href="/readme/stories/ruth-ikegah" class="text-zinc-800 box-border block break-words">
                                                <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">Putting the African open source community on the map</span>
                                                </h3>
                                            </a>
                                            <p class="text-base box-border leading-6 break-words">
                                                Ruth’s dream is to show people that Africans aren’t just consumers of open source: They’re creators as well.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="box-border break-words pt-8 pb-4 md:py-16">
                                <div class="box-border max-w-[1540px] break-words mt-8 mb-10 mx-auto px-6 md:mt-10 md:mb-16 md:px-10">
                                    <div class="box-border block justify-between break-words border-neutral-900 border-t md:flex">
                                        <h2 class="text-4xl box-border inline-block tracking-[-0.9px] leading-[39.6px] min-h-0 min-w-0 break-words uppercase border-neutral-800 pt-4 border-t-[16px] font-blimone md:text-5xl md:block md:tracking-[-1.2px] md:leading-[52.8px] md:min-h-[auto] md:min-w-[auto] md:pt-6">
                                            Guides
                                        </h2>
                                        <a href="/readme/guides" class="text-indigo-500 text-base font-semibold box-border block tracking-[0.8px] leading-6 min-h-0 min-w-0 break-words text-center uppercase py-4 md:min-h-[auto] md:min-w-[auto]">
                                            See all Guides <img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-36.svg" alt="Icon" class="box-border inline-block h-4 align-text-bottom w-4" />
                                            <span class="absolute box-border block h-px w-px overflow-hidden"> stories from Guides</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="box-border max-w-[1540px] break-words mx-auto px-6 md:px-10">
                                    <div class="[align-items:normal] box-border block break-words mb-16 mx-0 md:items-center md:flex md:-mx-6">
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto mb-6 px-0 md:min-h-[auto] md:min-w-[auto] md:w-6/12 md:mb-0 md:px-6"></div>
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto px-0 md:min-h-[auto] md:min-w-[auto] md:w-6/12 md:px-6">
                                            <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                                Nick Penston // Fidelity Investments
                                            </p>
                                            <a href="/readme/guides/federated-model" class="text-zinc-800 box-border block break-words">
                                                <h3 class="text-[52px] box-border tracking-[-1.3px] leading-[57.2px] break-words mb-4 font-blimone md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]"><span class="text-[52px] bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-1.3px] leading-[57.2px] break-words md:text-[57.6px] md:tracking-[-1.44px] md:leading-[63.36px]">Scaling standards and community in your organization</span>
                                                </h3>
                                            </a>
                                            <p class="text-xl box-border leading-7 break-words md:text-2xl md:leading-8">
                                                Learn how to implement open source community ideas to spread best practices.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="box-border block flex-wrap break-words mx-0 md:flex md:-mx-6">
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto mb-16 px-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:px-6">
                                            <div class="relative box-border break-words mb-6"></div>
                                            <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                                Denys Lashchevskyi // Betsson
                                            </p>
                                            <a href="/readme/guides/custom-codeql-queries" class="text-zinc-800 box-border block break-words">
                                                <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">A beginner’s guide to running and managing custom CodeQL queries</span>
                                                </h3>
                                            </a>
                                            <p class="text-base box-border leading-6 break-words">
                                                Transform your code into a structured database that you can use to surface security vulnerabilities and discover new insights.
                                            </p>
                                        </div>
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto mb-16 px-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:px-6">
                                            <div class="relative box-border break-words mb-6"></div>
                                            <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                                Niek Palm // Philips
                                            </p>
                                            <a href="/readme/guides/github-runners-philips" class="text-zinc-800 box-border block break-words">
                                                <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">Provisioning self-hosted GitHub Actions runners on demand</span>
                                                </h3>
                                            </a>
                                            <p class="text-base box-border leading-6 break-words">
                                                How Philips optimized their CI/CD process using GitHub Actions and self-hosted runners.
                                            </p>
                                        </div>
                                        <div class="box-border min-h-0 min-w-0 break-words w-auto mb-16 px-0 md:min-h-[auto] md:min-w-[auto] md:w-[33.3333%] md:px-6">
                                            <div class="relative box-border break-words mb-6"></div>
                                            <p class="text-gray-600 box-border inline-block leading-5 break-words uppercase mb-2 font-ui_monospace">


                                                Mike Gifford // CivicActions
                                            </p>
                                            <a href="/readme/guides/fix-accessibility-bugs" class="text-zinc-800 box-border block break-words">
                                                <h3 class="text-2xl box-border tracking-[-0.24px] leading-[26.4px] break-words mb-4 font-hubot_sans md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]"><span class="text-2xl bg-[linear-gradient(rgba(0,0,0,0)_98.5%,rgb(109,219,144)_0px)] bg-no-repeat bg-size-[0px_100%] box-border tracking-[-0.24px] leading-[26.4px] break-words md:text-[32px] md:tracking-[-0.32px] md:leading-[35.2px]">Treat accessibility issues as bugs, not feature requests</span>
                                                </h3>
                                            </a>
                                            <p class="text-base box-border leading-6 break-words">
                                                Follow Drupal’s lead: Prioritize and systematically squash accessibility bugs.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-border break-words">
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
                                                    <li class="box-border break-words text-left mr-6"><a href="https://twitter.com/github" aria-label="Follow on Twitter" class="text-blue-600 items-center box-border flex justify-center break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-37.svg" alt="Icon" class="text-gray-300 box-border h-5 w-4" />
                                                        </a>
                                                    </li>
                                                    <li class="box-border break-words text-left mr-6"><a href="https://www.facebook.com/GitHub" aria-label="Follow on Facebook" class="text-blue-600 items-center box-border flex justify-center break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-38.svg" alt="Icon" class="text-gray-300 box-border h-5" />
                                                        </a>
                                                    </li>
                                                    <li class="box-border break-words text-left mr-6"><a href="https://www.instagram.com/github" aria-label="Follow on Instagram" class="text-blue-600 items-center box-border flex justify-center break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-39.svg" alt="Icon" class="text-gray-300 box-border h-5" />
                                                        </a>
                                                    </li>
                                                    <li class="box-border break-words text-left mr-6"><a href="https://www.linkedin.com/company/github" aria-label="Follow on LinkedIn" class="text-blue-600 items-center box-border flex justify-center break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-40.svg" alt="Icon" class="text-gray-300 box-border h-5" />
                                                        </a>
                                                    </li>
                                                    <li class="box-border break-words text-left mr-6"><a href="/readme.rss" aria-label="Grab the ReadME Project RSS link" class="text-blue-600 items-center box-border flex justify-center break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-41.svg" alt="Icon" class="text-gray-300 box-border h-5" />
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="relative text-white bg-indigo-500 box-border min-h-0 min-w-0 break-words w-auto z-[1] ml-0 my-0 px-4 py-10 md:ml-[-25%] md:min-h-[auto] md:min-w-[auto] md:w-[41.6667%] md:mt-16 md:-mb-16 md:px-16 md:py-20">
                                        <h4 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words uppercase font-blimone md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><a href="https://github.com/readme/nominate" class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">Nominate a developer<span class="text-2xl items-start box-border inline-flex tracking-[-0.6px] leading-[26.4px] break-words ml-1 md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-42.svg" alt="Icon" class="text-2xl box-border h-6 tracking-[-0.6px] leading-[26.4px] align-text-bottom w-6 md:text-[25.6px] md:h-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:w-[25.6px]" />
                                                </span>
                                            </a>
                                        </h4>
                                        <p class="text-base box-border leading-6 break-words md:text-xl md:leading-7">Nominate inspiring developers and projects you think we should feature in The ReadME Project.</p>
                                        <h4 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words uppercase pt-10 font-blimone md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:pt-16"><a href="https://github.com/sponsors" class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">Support the community<span class="text-2xl items-start box-border inline-flex tracking-[-0.6px] leading-[26.4px] break-words ml-1 md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-42.svg" alt="Icon" class="text-2xl box-border h-6 tracking-[-0.6px] leading-[26.4px] align-text-bottom w-6 md:text-[25.6px] md:h-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:w-[25.6px]" />
                                                </span>
                                            </a>
                                        </h4>
                                        <p class="text-base box-border leading-6 break-words md:text-xl md:leading-7">Recognize developers working behind the scenes and help open source projects get the resources they need.</p>
                                        <h4 class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words uppercase pt-10 font-blimone md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:pt-16"><a aria-label="Sign up for the newsletter (opens in a new tab)" href="https://resources.github.com/newsletter-open-source/" class="text-2xl box-border tracking-[-0.6px] leading-[26.4px] break-words md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]">
                                                Sign up for the newsletter
                                                <span class="text-2xl items-start box-border inline-flex tracking-[-0.6px] leading-[26.4px] break-words ml-1 md:text-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px]"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-42.svg" alt="Icon" class="text-2xl box-border h-6 tracking-[-0.6px] leading-[26.4px] align-text-bottom w-6 md:text-[25.6px] md:h-[25.6px] md:tracking-[-0.64px] md:leading-[28.16px] md:w-[25.6px]" />
                                                </span>
                                            </a>
                                        </h4>
                                        <p class="text-base box-border leading-6 break-words md:text-xl md:leading-7">Sharpen your open source skills with tips, tools, and insights. Delivered monthly.</p>
                                    </div>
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
                    <section class="box-border break-words w-full mb-8 pr-0 md:w-[33.3333%] md:pr-6"><a href="/" aria-label="Go to GitHub homepage" class="box-border inline-block break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-43.svg" alt="Icon" class="box-border h-[30px]" />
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
                            <li class="box-border break-words text-left"><a href="https://www.linkedin.com/company/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-44.svg" alt="Icon" class="box-border h-[18px] w-[19px]" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on LinkedIn</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://www.instagram.com/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-45.svg" alt="Icon" class="box-border h-[18px] w-[18px]" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on Instagram</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://www.youtube.com/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-46.svg" alt="Icon" class="box-border h-4 w-[23px]" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on YouTube</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://x.com/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-47.svg" alt="Icon" class="box-border h-4 w-4" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on X</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://www.tiktok.com/@github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-48.svg" alt="Icon" class="box-border h-[18px] w-[18px]" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on TikTok</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://www.twitch.tv/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-49.svg" alt="Icon" class="box-border h-[18px] w-[18px]" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub on Twitch</span>
                                </a>
                            </li>
                            <li class="box-border break-words text-left"><a href="https://github.com/github" class="text-gray-600 box-border block outline-offset-[2.39062px] break-words"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-50.svg" alt="Icon" class="box-border h-5 w-5" />
                                    <span class="absolute box-border block h-px w-px overflow-hidden">GitHub’s organization on GitHub</span>
                                </a>
                            </li>
                        </ul>
                        <locale-selector class="box-border block break-words"><experimental-action-menu class="text-gray-600 box-border break-words"><button role="button" aria-label="English - Select language" type="button" class="relative text-zinc-800 text-sm font-medium items-center bg-transparent gap-x-1 flex fill-gray-600 h-8 justify-between leading-[21px] min-w-max break-words gap-y-1 text-center p-0 rounded-md"><span class="content-center items-center box-border grid fill-gray-600 grow shrink-0 [grid-template-areas:'leadingVisual_text_trailingVisual'] grid-cols-[min-content_minmax(0px,auto)_min-content] justify-center break-words"><span class="box-border block fill-gray-600 col-end-[text] col-start-[text] row-end-[text] row-start-[text] leading-[19.999px] break-words text-nowrap"><span class="box-border fill-gray-600 break-words text-nowrap"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-51.svg" alt="Icon" class="text-gray-600 box-border inline-block h-4 text-nowrap align-text-bottom w-4 mr-1" />
                                                <span class="text-gray-600 text-xs box-border fill-gray-600 leading-[17.142px] break-words text-nowrap">English</span>
                                                <img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-52.svg" alt="Icon" class="text-gray-600 box-border inline-block h-4 text-nowrap align-text-bottom w-4 ml-1" />
                                            </span>
                                        </span>
                                    </span>
                                </button>
                                <div class="absolute box-border break-words z-[999]">
                                    <div class="text-neutral-800 bg-white shadow-[rgba(209,217,224,0.5)_0px_0px_0px_1px,rgba(37,41,46,0.04)_0px_6px_12px_-3px,rgba(37,41,46,0.12)_0px_6px_18px_0px] box-border hidden flex-col min-w-48 break-words m-auto rounded-xl inset-0">
                                        <div class="text-sm box-border grow leading-[21px] break-words overflow-auto">
                                            <ul role="menu" class="box-border break-words p-2">
                                                <li role="none" class="relative box-border list-none break-words text-left rounded-md"><a href="" role="menuitem" class="relative items-start box-border grid [grid-template-areas:'leadingAction_leadingVisual_label_trailingVisual_trailingAction'] grid-cols-[min-content_min-content_minmax(0px,auto)_min-content_min-content] grid-rows-[min-content] break-words w-full px-2 py-1.5 rounded-md"><span class="relative box-border flex col-end-[label] col-start-[label] row-end-[label] row-start-[label] leading-5 break-words">
                                                            <div class="box-border shrink-0 break-words text-center w-4 mr-2"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-53.svg" alt="Icon" class="box-border inline-block h-4 align-text-bottom w-4" />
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
        <div class="relative bg-[linear-gradient(rgb(255,235,233),rgb(255,235,233))] box-border hidden ml-[-487px] break-words w-[974px] z-[2] border border-rose-400/40 mr-[3px] px-4 py-5 rounded-md border-solid top-[66px] inset-x-0 md:top-[72px]"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-54.svg" alt="Icon" class="text-red-600 box-border inline-block h-4 align-text-top w-4 mr-3" />
            <button type="button" aria-label="Dismiss error" class="text-black bg-transparent block float-right break-words text-center -mt-1"><img src="https://c.animaapp.com/me4ek50eMRTRfb/assets/icon-55.svg" alt="Icon" class="text-red-600 box-border inline-block h-4 align-text-bottom w-4" />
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