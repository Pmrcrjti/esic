import Link from "next/link";
import { Search, FileText, ChevronRight, BarChart3, ShieldCheck, MailPlus } from "lucide-react";

export default function Home() {
  return (
    <main className="min-h-screen">
      {/* Dynamic Header / Hero */}
      <header className="relative bg-gradient-to-br from-slate-900 to-slate-800 text-white overflow-hidden">
        <div className="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10 mix-blend-overlay"></div>
        <div className="container relative z-10 py-20 lg:py-32">
          <div className="max-w-3xl animate-fade-in">
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-sm font-medium mb-6 backdrop-blur-sm">
              <ShieldCheck className="w-4 h-4 text-emerald-400" />
              <span>Protegido pela Lei de Acesso à Informação (LAI)</span>
            </div>
            <h1 className="text-5xl lg:text-7xl font-bold tracking-tight mb-6">
              Portal <span style={{ color: "var(--accent-color)" }}>E-SIC</span>
            </h1>
            <p className="text-lg text-slate-300 lg:text-xl mb-10 max-w-2xl leading-relaxed">
              Sistema Eletrônico de Informações ao Cidadão. Acesso fácil, transparente e ágil aos dados da gestão pública baseando-se na lei nº 12.527/2011.
            </p>
            <div className="flex flex-wrap gap-4">
              <Link href="/pedidos/novo" className="btn-primary group">
                <FileText className="w-5 h-5 group-hover:scale-110 transition-transform" />
                Fazer Solicitação
              </Link>
              <Link href="/pedidos/acompanhar" className="bg-white/10 hover:bg-white/20 border border-white/20 text-white px-6 py-3 rounded-lg font-medium transition-all flex items-center gap-2 backdrop-blur-sm">
                <Search className="w-5 h-5" />
                Consultar Protocolo
              </Link>
            </div>
          </div>
        </div>
        
        {/* Abstract shapes */}
        <div className="absolute -bottom-16 -right-16 w-96 h-96 bg-blue-600 rounded-full mix-blend-screen filter blur-3xl opacity-40 animate-pulse"></div>
        <div className="absolute top-10 right-20 w-72 h-72 bg-cyan-500 rounded-full mix-blend-screen filter blur-3xl opacity-30"></div>
      </header>

      {/* Quick Actions / Metric Cards */}
      <section className="container -mt-12 relative z-20 pb-20">
        <div className="grid md:grid-cols-3 gap-6 animate-slide-up" style={{ animationDelay: '0.2s' }}>
          
          <Link href="/pedidos/novo" className="glass-panel p-8 group hover:-translate-y-2 transition-transform cursor-pointer block">
            <div className="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/40 text-blue-600 flex items-center justify-center mb-6 border border-blue-100 dark:border-blue-800">
              <MailPlus className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold mb-3">Pedidos Eletrônicos</h3>
            <p className="text-slate-500 dark:text-slate-400 mb-6 line-clamp-3">
              Registre suas solicitações 100% online, envie arquivos e receba respostas ágeis dos órgãos vinculados da prefeitura.
            </p>
            <div className="flex items-center text-blue-600 font-medium group-hover:text-blue-800 dark:group-hover:text-blue-400">
              Começar agora <ChevronRight className="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" />
            </div>
          </Link>

          <Link href="/transparencia" className="glass-panel p-8 group hover:-translate-y-2 transition-transform cursor-pointer block">
            <div className="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/40 text-emerald-600 flex items-center justify-center mb-6 border border-emerald-100 dark:border-emerald-800">
              <BarChart3 className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold mb-3">Transparência Ativa</h3>
            <p className="text-slate-500 dark:text-slate-400 mb-6 line-clamp-3">
              Acesse nosso painel para visualizar estatísticas públicas, prazos atendidos e o fluxo de resoluções de trâmites.
            </p>
            <div className="flex items-center text-emerald-600 font-medium group-hover:text-emerald-800 dark:group-hover:text-emerald-400">
              Ver estatísticas <ChevronRight className="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" />
            </div>
          </Link>

          <Link href="/pedidos/acompanhar" className="glass-panel p-8 group hover:-translate-y-2 transition-transform cursor-pointer block">
            <div className="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/40 text-amber-600 flex items-center justify-center mb-6 border border-amber-100 dark:border-amber-800">
              <Search className="w-6 h-6" />
            </div>
            <h3 className="text-xl font-bold mb-3">Pesquisa Avançada</h3>
            <p className="text-slate-500 dark:text-slate-400 mb-6 line-clamp-3">
              Localize protocolos e documentos instantaneamente informando apenas os dados do registro ou a chave eletrônica.
            </p>
            <div className="flex items-center text-amber-600 font-medium group-hover:text-amber-800 dark:group-hover:text-amber-400">
              Rastrear pedido <ChevronRight className="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" />
            </div>
          </Link>

        </div>
      </section>

    </main>
  );
}
