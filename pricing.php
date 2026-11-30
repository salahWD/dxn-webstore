<?php
session_start();
include 'init.php';

$products_info = get_products($country["id"]); // products info ( count & list of products )

$products = $products_info[1]; // products array
$count_view = $products_info[0]; // products count
$page_css = './css/pricing.css';
include $inc . 'header.php';

?>

<section class="py-24">

  <div class="container mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="mb-12">
      <h2 class="font-manrope text-5xl text-center font-bold text-gray-900 mb-4">إختر الباقة المناسبة لك</h2>
      <p class="text-gray-500 text-center leading-6 mb-9">لديك 7 ايام من التجربة المجانية</p>
    </div>

    <div class="plans space-y-8 flex sm:gap-6 xl:gap-8 lg:space-y-0 lg:items-center">

      <div
        class="plan flex flex-col max-w-sm text-gray-900 rounded-2xl bg-green-50 transition-all duration-500 hover:bg-green-100">
        <div
          class="badge uppercase bg-gradient-to-r from-green-600 to-violet-600 rounded-t-2xl p-3 text-center text-white">
          الأفضل قيمة</div>
        <div class="p-6 xl:py-9 xl:px-12">
          <h3 class="font-manrope text-2xl font-bold mb-3">الباقة السنوية</h3>
          <div class="flex items-center mb-6"><span
              class="font-manrope ml-2 text-6xl font-semibold text-green-600">$50</span>
            <span
              class="text-xl text-gray-500">/ سنوياً</span>
          </div>
          <ul class="mb-12 space-y-6 text-right text-lg">
            <li class="flex items-center space-x-4">
              <svg class="flex-shrink-0 w-6 h-6 text-green-600"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" fill="none">
                <path
                  d="M10 14.7875L13.0959 17.8834C13.3399 18.1274 13.7353 18.1275 13.9794 17.8838L20.625 11.25M15 27.5C8.09644 27.5 2.5 21.9036 2.5 15C2.5 8.09644 8.09644 2.5 15 2.5C21.9036 2.5 27.5 8.09644 27.5 15C27.5 21.9036 21.9036 27.5 15 27.5Z"
                  stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                  stroke-linejoin="round">
                </path>
              </svg>
              <span>AI Advisor</span>
            </li>
            <li class="flex items-center space-x-4">
              <svg class="flex-shrink-0 w-6 h-6 text-green-600"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" fill="none">
                <path
                  d="M10 14.7875L13.0959 17.8834C13.3399 18.1274 13.7353 18.1275 13.9794 17.8838L20.625 11.25M15 27.5C8.09644 27.5 2.5 21.9036 2.5 15C2.5 8.09644 8.09644 2.5 15 2.5C21.9036 2.5 27.5 8.09644 27.5 15C27.5 21.9036 21.9036 27.5 15 27.5Z"
                  stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                  stroke-linejoin="round">
                </path>
              </svg>
              <span>Unlimited auto tracking</span>
            </li>
            <li class="flex items-center space-x-4">
              <svg class="flex-shrink-0 w-6 h-6 text-green-600"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" fill="none">
                <path
                  d="M10 14.7875L13.0959 17.8834C13.3399 18.1274 13.7353 18.1275 13.9794 17.8838L20.625 11.25M15 27.5C8.09644 27.5 2.5 21.9036 2.5 15C2.5 8.09644 8.09644 2.5 15 2.5C21.9036 2.5 27.5 8.09644 27.5 15C27.5 21.9036 21.9036 27.5 15 27.5Z"
                  stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                  stroke-linejoin="round"></path>
              </svg><span>1 Day transaction clearing</span>
            </li>
            <li class="flex items-center space-x-4"><svg class="flex-shrink-0 w-6 h-6 text-green-600"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" fill="none">
                <path
                  d="M10 14.7875L13.0959 17.8834C13.3399 18.1274 13.7353 18.1275 13.9794 17.8838L20.625 11.25M15 27.5C8.09644 27.5 2.5 21.9036 2.5 15C2.5 8.09644 8.09644 2.5 15 2.5C21.9036 2.5 27.5 8.09644 27.5 15C27.5 21.9036 21.9036 27.5 15 27.5Z"
                  stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                  stroke-linejoin="round"></path>
              </svg><span>Priority customer support</span></li>
            <li class="flex items-center space-x-4"><svg class="flex-shrink-0 w-6 h-6 text-green-600"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" fill="none">
                <path
                  d="M10 14.7875L13.0959 17.8834C13.3399 18.1274 13.7353 18.1275 13.9794 17.8838L20.625 11.25M15 27.5C8.09644 27.5 2.5 21.9036 2.5 15C2.5 8.09644 8.09644 2.5 15 2.5C21.9036 2.5 27.5 8.09644 27.5 15C27.5 21.9036 21.9036 27.5 15 27.5Z"
                  stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                  stroke-linejoin="round"></path>
              </svg><span>All Widget Access</span></li>
          </ul>
          <a class="btn-primary" target="_blank" href="https://wa.me/96181344798">اشترك الأن</a>
        </div>
      </div>

      <div
        class="plan flex flex-col max-w-sm text-gray-900 rounded-2xl bg-gray-50 p-6 xl:py-9 xl:px-12 transition-all duration-500 hover:bg-gray-100">
        <h3 class="font-manrope text-2xl font-bold mb-3">الباقة الشهرية</h3>
        <div class="flex items-center mb-6">
          <span
            class="font-manrope ml-2 text-6xl font-semibold">$5</span>
          <span
            class="text-xl text-gray-500">/ شهرياً</span>
        </div>
        <ul class="mb-12 space-y-6 text-right text-lg text-gray-500">
          <li class="flex items-center space-x-4">
            <svg class="flex-shrink-0 w-6 h-6 text-green-600"
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" fill="none">
              <path
                d="M10 14.7875L13.0959 17.8834C13.3399 18.1274 13.7353 18.1275 13.9794 17.8838L20.625 11.25M15 27.5C8.09644 27.5 2.5 21.9036 2.5 15C2.5 8.09644 8.09644 2.5 15 2.5C21.9036 2.5 27.5 8.09644 27.5 15C27.5 21.9036 21.9036 27.5 15 27.5Z"
                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                stroke-linejoin="round">
              </path>
            </svg>
            <span>AI Advisor</span>
          </li>
          <li class="flex items-center space-x-4">
            <svg class="flex-shrink-0 w-6 h-6 text-green-600"
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" fill="none">
              <path
                d="M10 14.7875L13.0959 17.8834C13.3399 18.1274 13.7353 18.1275 13.9794 17.8838L20.625 11.25M15 27.5C8.09644 27.5 2.5 21.9036 2.5 15C2.5 8.09644 8.09644 2.5 15 2.5C21.9036 2.5 27.5 8.09644 27.5 15C27.5 21.9036 21.9036 27.5 15 27.5Z"
                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                stroke-linejoin="round">
              </path>
            </svg>
            <span>Unlimited auto tracking</span>
          </li>
          <li class="flex items-center space-x-4">
            <svg class="flex-shrink-0 w-6 h-6 text-green-600"
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" fill="none">
              <path
                d="M10 14.7875L13.0959 17.8834C13.3399 18.1274 13.7353 18.1275 13.9794 17.8838L20.625 11.25M15 27.5C8.09644 27.5 2.5 21.9036 2.5 15C2.5 8.09644 8.09644 2.5 15 2.5C21.9036 2.5 27.5 8.09644 27.5 15C27.5 21.9036 21.9036 27.5 15 27.5Z"
                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                stroke-linejoin="round">
              </path>
            </svg>
            <span>1 Day transaction clearing</span>
          </li>
          <li class="flex items-center space-x-4">
            <svg class="flex-shrink-0 w-6 h-6 text-green-600"
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" fill="none">
              <path
                d="M10 14.7875L13.0959 17.8834C13.3399 18.1274 13.7353 18.1275 13.9794 17.8838L20.625 11.25M15 27.5C8.09644 27.5 2.5 21.9036 2.5 15C2.5 8.09644 8.09644 2.5 15 2.5C21.9036 2.5 27.5 8.09644 27.5 15C27.5 21.9036 21.9036 27.5 15 27.5Z"
                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                stroke-linejoin="round">
              </path>
            </svg>
            <span>Priority customer support</span>
          </li>
          <li class="flex items-center space-x-4">
            <svg class="flex-shrink-0 w-6 h-6 text-green-600"
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" fill="none">
              <path
                d="M10 14.7875L13.0959 17.8834C13.3399 18.1274 13.7353 18.1275 13.9794 17.8838L20.625 11.25M15 27.5C8.09644 27.5 2.5 21.9036 2.5 15C2.5 8.09644 8.09644 2.5 15 2.5C21.9036 2.5 27.5 8.09644 27.5 15C27.5 21.9036 21.9036 27.5 15 27.5Z"
                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                stroke-linejoin="round">
              </path>
            </svg>
            <span>All Widget Access</span>
          </li>
        </ul>
        <a class="btn-primary" target="_blank" href="https://wa.me/96181344798">اشترك الأن</a>
      </div>

    </div>
  </div>
</section>

<?php include $inc . 'footer.php'; ?>