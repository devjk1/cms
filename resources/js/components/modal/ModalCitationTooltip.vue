<script setup>
import QuestionMark from "@/components/svg/QuestionMark.vue";

const props = defineProps({
    type: {
        type: String,
        required: false,
    },
});
const classes = "text-xl tracking-wider";
const spanClasses = "bg-brand-accent py-1";
const noteClasses = "italic mb-4";
const archiveLink = "https://web.archive.org/save";
</script>

<template>
    <div class="flex flex-col gap-4 max-w-3xl p-8 rounded-md bg-brand-modal">
        <div
            v-if="type === 'sourceTitle'"
            :class="classes"
        >
            R. L. Myer, “Parametric oscillators and nonlinear materials,” in
            <span :class="spanClasses">Nonlinear Optics</span>
            , vol. 4, P. G. Harper and B. S. Wherret, Eds., San Francisco, CA, USA: Academic, 1977, pp. 47–160.
        </div>
        <div
            v-if="type === 'sourceVolume'"
            :class="classes"
        >
            R. L. Myer, “Parametric oscillators and nonlinear materials,” in Nonlinear Optics, vol.
            <span :class="spanClasses">4</span>
            , P. G. Harper and B. S. Wherret, Eds., San Francisco, CA, USA: Academic, 1977, pp. 47–160.
        </div>
        <div
            v-if="type === 'sourceEdition'"
            :class="classes"
        >
            G. O. Young, “Synthetic structure of industrial plastics,” in Plastics, vol. 3, Polymers of Hexadromicon, J. Peters, Ed.,
            <span :class="spanClasses">2</span>
            nd ed. New York, NY, USA: McGraw-Hill, 1964, pp. 15–64. [Online]. Available: https://www.scirp.org
        </div>
        <div
            v-if="type === 'sourceVolumeTitle'"
            :class="classes"
        >
            G. O. Young, “Synthetic structure of industrial plastics,” in Plastics, vol. 3,
            <span :class="spanClasses">Polymers of Hexadromicon</span>
            , J. Peters, Ed., 2nd ed. New York, NY, USA: McGraw-Hill, 1964, pp. 15–64. [Online]. Available: https://www.scirp.org
        </div>
        <div
            v-if="type === 'sourceDOI'"
            :class="classes"
        >
            J. Zhao, G. Sun, G. H. Loh, and Y. Xie, “Energy-efficient GPU design with reconfigurable in-package graphics memory,” in Proc. ACM/IEEE Int.
            Symp. Low Power Electron. Design (ISLPED), Jul. 2012, pp. 403–408, doi:
            <span :class="spanClasses">10.1145/2333660.2333752</span>
        </div>
        <div
            v-if="type === 'sourceSeries'"
            :class="classes"
        >
            U.S. v. Councilman, Federal Reporter,
            <span :class="spanClasses">3</span>
            rd Series, vol. 373, 2004, p. 204 (U.S. Court of Appeals for the First Circuit).
        </div>
        <div
            v-if="type === 'sourceSeriesTitle'"
            :class="classes"
        >
            M. Abramowitz and I. A. Stegun, Eds. Handbook of Mathematical Functions (
            <span :class="spanClasses">Applied Mathematics Series 55</span>
            ). Washington, DC, USA: NBS, 1964, pp. 32–33
        </div>
        <div
            v-if="type === 'citationChapterTitle'"
            :class="classes"
        >
            R. L. Myer, “
            <span :class="spanClasses">Parametric oscillators and nonlinear materials</span>
            ,” in Nonlinear Optics, vol. 4, P. G. Harper and B. S. Wherret, Eds., San Francisco, CA, USA: Academic, 1977, pp. 47–160.
        </div>
        <div
            v-if="type === 'journalVolume'"
            :class="classes"
        >
            T. S. Hsia, “System identification,” in IEDM Tech. Dig., 1993, vol.
            <span :class="spanClasses">2</span>
            , no. 8, pp. 6–13.
        </div>
        <div
            v-if="type === 'journalIssueNumber'"
            :class="classes"
        >
            T. S. Hsia, “System identification,” in IEDM Tech. Dig., 1993, vol. 2, no.
            <span :class="spanClasses">8</span>
            , pp. 6–13.
        </div>
        <div
            v-if="type === 'journalTitle'"
            :class="classes"
        >
            T. S. Hsia, “System identification,” in
            <span :class="spanClasses">IEDM Tech. Dig.</span>
            , 1993, vol. 2, no. 8, pp. 6–13.
        </div>
        <div
            v-if="type === 'sourceReportNumber'"
            :class="classes"
        >
            R. E. Haskell and C. T. Case, “Transient signal propagation in lossless isotropic plasmas,” USAF Cambridge Res. Labs., Cambridge, MA, USA,
            <span :class="spanClasses">Rep. ARCRL-66-234 (II)</span>
            , 1994, vol. 2.
        </div>
        <div
            v-if="type === 'citationStandardNumber'"
            :class="classes"
        >
            Parameter Values for Ultra-High Definition Television Systems for Switzerland, Production and International Programme Exchange,
            <span :class="spanClasses">Rec. ITU-R BT.2020-2</span>
            , International Telecommunications Union, Geneva, Switzerland, Oct. 2015.
        </div>
        <div
            v-if="type === 'citationOpener'"
            :class="classes"
        >
            <div :class="noteClasses">(Free-hand section before Pages)</div>
            <div>
                L. T. Wu et al., “Real-time analytic sensitivity method for transient security assessment and prevent control,” Proc. Inst. Elect. Eng.,
                vol. 135,
                <span :class="spanClasses">pt. C</span>
                , pp. 107-117, Mar. 1988.
            </div>
        </div>
        <div
            v-if="type === 'citationChapter'"
            :class="classes"
        >
            T. Ogura, “Electronic government and surveillance-oriented society,” in Theorizing Surveillance: The Panopticon and Beyond. Cullompton, U.K.:
            Willan, 2006, ch.
            <span :class="spanClasses">13</span>
            , pp. 270–295.
        </div>
        <div
            v-if="type === 'citationSection'"
            :class="classes"
        >
            L. S. Pontryagin, V. G. Boltyanskii, R. V. Gamkrelidze, and E. F. Mishchenko, “The Maximum Principle,” in The Mathematical Theory of Optimal
            Processes, Moscow, USSR: Izdatel'stvo Nauka (in Russian), 1961, ch. 1, sect.
            <span :class="spanClasses">3</span>
            , pp. 17-20.
        </div>
        <div
            v-if="type === 'citationPp'"
            :class="classes"
        >
            L. S. Pontryagin, V. G. Boltyanskii, R. V. Gamkrelidze, and E. F. Mishchenko, “The Maximum Principle,” in The Mathematical Theory of Optimal
            Processes, Moscow, USSR: Izdatel'stvo Nauka (in Russian), 1961, ch. 1, sect. 3, pp.
            <span :class="spanClasses">17-20</span>
            .
        </div>
        <div
            v-if="type === 'citationCloser'"
            :class="classes"
        >
            <div :class="noteClasses">(Free-hand section after Pages)</div>
            <div>
                Olmstead v. United States, U.S. Reports, vol. 277, 1928, p. 478
                <span :class="spanClasses">(Justice Brandeis, dissenting)</span>
                .
            </div>
        </div>
        <div
            v-if="type === 'conferenceVolume'"
            :class="classes"
        >
            C. T. Meadow and D. W. Waugh, “Computer assisted interrogation,” in 1991 Fall Joint Comput. Conf., Proc. AFIPS Conf., vol.
            <span :class="spanClasses">29</span>
            . Washington, DC, USA: Spartan, 1991, pp. 381–394.
        </div>
        <div
            v-if="type === 'conferenceIssueNumber'"
            :class="classes"
        >
            T. S. Hsia, “System identification,” in IEDM Tech. Dig., 1993, vol. 2, no.
            <span :class="spanClasses">8</span>
            , pp. 6–13.
        </div>
        <div
            v-if="type === 'conference'"
            :class="classes"
        >
            D. Caratelli, M. C. Viganó, G. Toso, and P. Angeletti, “Analytical placement technique for sparse arrays,” presented at the
            <span :class="spanClasses">32nd ESA Antenna Workshop</span>
            , Noordwijk, The Netherlands, Oct. 5–8, 2010.
        </div>
        <div
            v-if="type === 'conferenceDate'"
            :class="classes"
        >
            D. Caratelli, M. C. Viganó, G. Toso, and P. Angeletti, “Analytical placement technique for sparse arrays,” presented at the 32nd ESA Antenna
            Workshop, Noordwijk, The Netherlands,
            <span :class="spanClasses">Oct. 5–8, 2010</span>
            .
        </div>
        <div
            v-if="type === 'sourcePaperNumber'"
            :class="classes"
        >
            G. W. Juette and L. E. Zeffanella, “Radio noise currents on short sections on bundle conductors,” presented at the IEEE Summer Power Meeting,
            Dallas, TX, USA, Jun. 22–27, 1990,
            <span :class="spanClasses">Paper 90 SM 690-0 PWRS</span>
            .
        </div>
        <div
            v-if="type === 'sourceArxivNumber'"
            :class="classes"
        >
            S. Urazhdin, N. O. Birge, W. P. Pratt Jr., and J. Bass, “Current-driven magnetic excitations in permalloy-based multilayer nanopillars,” 2003,
            arXiv:
            <span :class="spanClasses">0303149</span>
            .
        </div>
        <div
            v-if="type === 'sourceTranslator'"
            :class="classes"
        >
            R. Menchú, Crossing Borders, trans.
            <span :class="spanClasses">Ann Wright, Ed.</span>
            , New York, NY, USA: Verso, 1999.
        </div>
        <div
            v-if="type === 'sourceLanguage'"
            :class="classes"
        >
            K. Ichiro, Thai Economy and Railway 1885–1935, Tokyo: Nihon Keizai Hyoronsha (in
            <span :class="spanClasses">Japanese</span>
            ), 2000.
        </div>
        <div
            v-if="type === 'sourcePatentNumber'"
            :class="classes"
        >
            J. P. Wilkinson, “Nonlinear resonant circuit devices,”
            <span :class="spanClasses">U.S. Patent 3 624 125</span>
            , Jul. 16, 1990.
        </div>
        <div
            v-if="type === 'sourceArticleNumber'"
            :class="classes"
        >
            R. Fardel, M. Nagel, F. Nuesch, T. Lippert, and A. Wokaun, “Fabrication of organic light emitting diode pixels by laser-assisted forward
            transfer,” Appl. Phys. Lett., vol. 91, no. 6, Aug. 2007, Art. no.
            <span :class="spanClasses">061103</span>
            .
        </div>
        <div
            v-if="type === 'sourceArticleNumber'"
            :class="classes"
        >
            R. Fardel, M. Nagel, F. Nuesch, T. Lippert, and A. Wokaun, “Fabrication of organic light emitting diode pixels by laser-assisted forward
            transfer,” Appl. Phys. Lett., vol. 91, no. 6, Aug. 2007, Art. no.
            <span :class="spanClasses">061103</span>
            .
        </div>
        <div
            v-if="type === 'accessedURL'"
            :class="classes"
        >
            The Terahertz Wave eBook. ZOmega Terahertz Corp., 2014. Accessed: May 19, 2014. [Online]. Available:
            <span :class="spanClasses">https://www.scribd.com/document/322662319/Thz-zomega-ebook-pdf-1206-sr-pdf</span>
        </div>
        <div
            v-if="type === 'accessedDate'"
            :class="classes"
        >
            <div class="mb-2">
                <span>Use the same date as when your</span>
                <span class="font-bold mx-3">Archived URL</span>
                <span>was created</span>
            </div>
            <div class="mb-12">
                <span>Check the</span>
                <QuestionMark class="size-6 inline mx-2" />
                <span>tooltip for</span>
                <span class="font-bold mx-3">Archived URL</span>
            </div>
            <div>
                The Terahertz Wave eBook. ZOmega Terahertz Corp., 2014. Accessed:
                <span :class="spanClasses">May 19, 2014</span>
                . [Online]. Available: https://www.scribd.com/ document/322662319/Thz-zomega-ebook-pdf-1206-sr-pdf
            </div>
        </div>
        <div
            v-if="type === 'accessedMedium'"
            :class="classes"
        >
            <div :class="noteClasses">Leave blank for [Online]</div>
            <div>
                J. Barney. (2011). Documenting literature [
                <span :class="spanClasses">PowerPoint slides</span>
                ]. Available: http://moodle.cotr/english/gill
            </div>
        </div>
        <div
            v-if="type === 'archivedURL'"
            :class="classes"
        >
            <div class="mb-12 text-2xl">
                Saving a website's content at the time of referencing
            </div>

            <div class="mb-8">
                To ensure our readers see the same content we have referenced, use the Wayback Machine
            </div>
            <div class="mb-8">
                <span>Click this link to the</span>
                <a
                    :href="archiveLink"
                    target="_blank"
                    rel="noopener noreferrer"
                    title="Internet Archive Wayback Machine"
                    class="underline mx-2"
                >
                    Internet Archive Wayback Machine
                </a>
            </div>
            <div class="mb-8">
                <span>Copy and paste your</span>
                <span class="font-bold mx-3">Accessed URL</span>
                <span>and click</span>
                <span class="font-bold mx-3">SAVE PAGE</span>
            </div>
            <div class="mb-8">
                <span>Once it has finished processing, you will see</span>
                <span class="font-bold mx-3">A snapshot was captured</span>
                <span>and a link in blue</span>
            </div>
            <div class="mb-8">
                <span>Right click the link and select</span>
                <span class="font-bod mx-3">Copy Link</span>
            </div>
            <div class="mb-8">
                <span>In our website, we can now paste this link into</span>
                <span class="font-bold mx-3">Archived URL</span>
                <span>The link URL should look similar to</span>
                <div class="mt-1">https://web.archive.org/web/000000/https://your.referenced.website</div>
            </div>
            <div class="mb-8">
                <span>This</span>
                <span class="font-bold mx-3">Archived URL</span>
                <span>will always show the same content, even though the website may have been updated later.</span>
            </div>
            <div class="mb-8">
                <span>Use the same date for</span>
                <span class="font-bold mx-3">Accessed Date</span>
                <span>as the date you created this</span>
                <span class="font-bold mx-3">Archived URL</span>
            </div>
        </div>
        <div
            v-if="type === 'publishedDate'"
            :class="classes"
        >
            <div>
                A. Histace, “Image restoration—Recent advances and applications,” in Super-Resolution Restoration and Image Reconstruction for Passive
                Millimeter Wave Imaging. Rijeka, Croatia: InTech,
                <span :class="spanClasses">2012</span>
                , pp. 25–45.
            </div>
            <div class="mt-4">
                J. P. Wilkinson, “Nonlinear resonant circuit devices,” U.S. Patent 3 624 125,
                <span :class="spanClasses">Jul. 16, 1990</span>
                .
            </div>
        </div>
        <div v-if="false">
            <span :class="spanClasses"></span>
        </div>
    </div>
</template>
