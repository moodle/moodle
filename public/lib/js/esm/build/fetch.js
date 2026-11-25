import R from"@moodle/lms/core/config";import d from"@moodle/lms/core/pending";import{getGlobalAbortSignal as m}from"./abort";/**
 * The core/fetch module allows you to make web service requests to the Moodle REST API.
 * State-changing requests include the session key in the X-Moodle-Sesskey header for cookie authentication.
 *
 * @module     core/fetch
 * @copyright  Andrew Lyons <andrew@nicols.co.uk>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 *
 * @example <caption>Perform a single GET request</caption>
 * import Fetch from 'core/fetch';
 *
 * const result = Fetch.performGet('mod_example', 'animals', { params: { type: 'mammal' } });
 *
 * result.then((response) => {
 *    // Do something with the Response object.
 * })
 * .catch((error) => {
 *     // Handle the error
 * });
 */class q{#e;#s;#t;#r;constructor(e){this.#e=e,this.#s=new Promise((t,s)=>{this.#t=t,this.#r=s})}get request(){return this.#e}get promise(){return this.#s}handleResponse(e){e.ok?this.#t(e):this.#r(e.statusText)}}class l{static async request(e,t,{cachekey:s=null,headers:r={},params:o={},body:n=null,method:u="GET"}={}){const p=new d(`Requesting ${e}/${t} with ${u}`),a=l.#s(l.#e(e),t,{headers:r,params:o,method:u,body:n,cachekey:s}),i=await fetch(a.request);return p.resolve(),a.handleResponse(i),a.promise}static performGet(e,t,{cachekey:s=null,headers:r={},params:o={}}={}){return this.request(e,t,{cachekey:s,headers:r,params:o,method:"GET"})}static performHead(e,t,{headers:s={},params:r={}}={}){return this.request(e,t,{headers:s,params:r,method:"HEAD"})}static performPost(e,t,{headers:s={},body:r}){return this.request(e,t,{headers:s,body:r,method:"POST"})}static performPut(e,t,{headers:s={},body:r}){return this.request(e,t,{headers:s,body:r,method:"PUT"})}static performPatch(e,t,{headers:s={},body:r}){return this.request(e,t,{headers:s,body:r,method:"PATCH"})}static performDelete(e,t,{headers:s={},params:r={},body:o=null}={}){return this.request(e,t,{headers:s,body:o,params:r,method:"DELETE"})}static#e(e){return e.replace(/^core_/,"")}static#s(e,t,{cachekey:s=null,headers:r={},params:o={},body:n=null,method:u="GET"}){const p=["rest","v2"];s&&s>1&&p.push(`cachekey:${s}`),p.push(e,t);const a=new URL(`${R.apibase}/${p.join("/").replaceAll("//","/")}`),i={method:u,headers:{...r,Accept:"application/json","Content-Type":"application/json",pageparent:R.traceId||""},signal:m()};if(["POST","PUT","PATCH","DELETE"].includes(u.toUpperCase())){const c=new Headers(i.headers);c.set("X-Moodle-Sesskey",R.sesskey),i.headers=Object.fromEntries(c.entries())}return Object.entries(o).forEach(([c,g])=>{a.searchParams.append(c,g)}),n&&(n instanceof FormData?i.body=n:typeof n=="object"?i.body=JSON.stringify(n):i.body=n),new q(new Request(a,i))}}export{l as default};
