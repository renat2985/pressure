<?php
declare(strict_types=1);
/*
 * Дневник давления — AGPL-3.0-only.
 * Copyright (C) 2026 Renat K. (renat2985) for the original MyWorld Pressure contributions.
 * Original project: https://github.com/renat2985/pressure
 *
 * Additional attribution term under GNU AGPL v3 section 7(b). For the
 * original AGPL-covered MyWorld Pressure contributions owned by Renat K. (renat2985),
 * preserve the copyright notice and original project URL above in the
 * source and in the displayed legal notices of versions containing them.
 *
 * Reuses the Money Manager UI and its openGym stylesheet and utilities, revision e4a68a9.
 * openGym © 2026 Duarte Santos: https://github.com/DuarteSantos8/openGym
 * Corresponding source: ?source=1
 */
/*
                    GNU AFFERO GENERAL PUBLIC LICENSE
                       Version 3, 19 November 2007

 Copyright (C) 2007 Free Software Foundation, Inc. <https://fsf.org/>
 Everyone is permitted to copy and distribute verbatim copies
 of this license document, but changing it is not allowed.

                            Preamble

  The GNU Affero General Public License is a free, copyleft license for
software and other kinds of works, specifically designed to ensure
cooperation with the community in the case of network server software.

  The licenses for most software and other practical works are designed
to take away your freedom to share and change the works.  By contrast,
our General Public Licenses are intended to guarantee your freedom to
share and change all versions of a program--to make sure it remains free
software for all its users.

  When we speak of free software, we are referring to freedom, not
price.  Our General Public Licenses are designed to make sure that you
have the freedom to distribute copies of free software (and charge for
them if you wish), that you receive source code or can get it if you
want it, that you can change the software or use pieces of it in new
free programs, and that you know you can do these things.

  Developers that use our General Public Licenses protect your rights
with two steps: (1) assert copyright on the software, and (2) offer
you this License which gives you legal permission to copy, distribute
and/or modify the software.

  A secondary benefit of defending all users' freedom is that
improvements made in alternate versions of the program, if they
receive widespread use, become available for other developers to
incorporate.  Many developers of free software are heartened and
encouraged by the resulting cooperation.  However, in the case of
software used on network servers, this result may fail to come about.
The GNU General Public License permits making a modified version and
letting the public access it on a server without ever releasing its
source code to the public.

  The GNU Affero General Public License is designed specifically to
ensure that, in such cases, the modified source code becomes available
to the community.  It requires the operator of a network server to
provide the source code of the modified version running there to the
users of that server.  Therefore, public use of a modified version, on
a publicly accessible server, gives the public access to the source
code of the modified version.

  An older license, called the Affero General Public License and
published by Affero, was designed to accomplish similar goals.  This is
a different license, not a version of the Affero GPL, but Affero has
released a new version of the Affero GPL which permits relicensing under
this license.

  The precise terms and conditions for copying, distribution and
modification follow.

                       TERMS AND CONDITIONS

  0. Definitions.

  "This License" refers to version 3 of the GNU Affero General Public License.

  "Copyright" also means copyright-like laws that apply to other kinds of
works, such as semiconductor masks.

  "The Program" refers to any copyrightable work licensed under this
License.  Each licensee is addressed as "you".  "Licensees" and
"recipients" may be individuals or organizations.

  To "modify" a work means to copy from or adapt all or part of the work
in a fashion requiring copyright permission, other than the making of an
exact copy.  The resulting work is called a "modified version" of the
earlier work or a work "based on" the earlier work.

  A "covered work" means either the unmodified Program or a work based
on the Program.

  To "propagate" a work means to do anything with it that, without
permission, would make you directly or secondarily liable for
infringement under applicable copyright law, except executing it on a
computer or modifying a private copy.  Propagation includes copying,
distribution (with or without modification), making available to the
public, and in some countries other activities as well.

  To "convey" a work means any kind of propagation that enables other
parties to make or receive copies.  Mere interaction with a user through
a computer network, with no transfer of a copy, is not conveying.

  An interactive user interface displays "Appropriate Legal Notices"
to the extent that it includes a convenient and prominently visible
feature that (1) displays an appropriate copyright notice, and (2)
tells the user that there is no warranty for the work (except to the
extent that warranties are provided), that licensees may convey the
work under this License, and how to view a copy of this License.  If
the interface presents a list of user commands or options, such as a
menu, a prominent item in the list meets this criterion.

  1. Source Code.

  The "source code" for a work means the preferred form of the work
for making modifications to it.  "Object code" means any non-source
form of a work.

  A "Standard Interface" means an interface that either is an official
standard defined by a recognized standards body, or, in the case of
interfaces specified for a particular programming language, one that
is widely used among developers working in that language.

  The "System Libraries" of an executable work include anything, other
than the work as a whole, that (a) is included in the normal form of
packaging a Major Component, but which is not part of that Major
Component, and (b) serves only to enable use of the work with that
Major Component, or to implement a Standard Interface for which an
implementation is available to the public in source code form.  A
"Major Component", in this context, means a major essential component
(kernel, window system, and so on) of the specific operating system
(if any) on which the executable work runs, or a compiler used to
produce the work, or an object code interpreter used to run it.

  The "Corresponding Source" for a work in object code form means all
the source code needed to generate, install, and (for an executable
work) run the object code and to modify the work, including scripts to
control those activities.  However, it does not include the work's
System Libraries, or general-purpose tools or generally available free
programs which are used unmodified in performing those activities but
which are not part of the work.  For example, Corresponding Source
includes interface definition files associated with source files for
the work, and the source code for shared libraries and dynamically
linked subprograms that the work is specifically designed to require,
such as by intimate data communication or control flow between those
subprograms and other parts of the work.

  The Corresponding Source need not include anything that users
can regenerate automatically from other parts of the Corresponding
Source.

  The Corresponding Source for a work in source code form is that
same work.

  2. Basic Permissions.

  All rights granted under this License are granted for the term of
copyright on the Program, and are irrevocable provided the stated
conditions are met.  This License explicitly affirms your unlimited
permission to run the unmodified Program.  The output from running a
covered work is covered by this License only if the output, given its
content, constitutes a covered work.  This License acknowledges your
rights of fair use or other equivalent, as provided by copyright law.

  You may make, run and propagate covered works that you do not
convey, without conditions so long as your license otherwise remains
in force.  You may convey covered works to others for the sole purpose
of having them make modifications exclusively for you, or provide you
with facilities for running those works, provided that you comply with
the terms of this License in conveying all material for which you do
not control copyright.  Those thus making or running the covered works
for you must do so exclusively on your behalf, under your direction
and control, on terms that prohibit them from making any copies of
your copyrighted material outside their relationship with you.

  Conveying under any other circumstances is permitted solely under
the conditions stated below.  Sublicensing is not allowed; section 10
makes it unnecessary.

  3. Protecting Users' Legal Rights From Anti-Circumvention Law.

  No covered work shall be deemed part of an effective technological
measure under any applicable law fulfilling obligations under article
11 of the WIPO copyright treaty adopted on 20 December 1996, or
similar laws prohibiting or restricting circumvention of such
measures.

  When you convey a covered work, you waive any legal power to forbid
circumvention of technological measures to the extent such circumvention
is effected by exercising rights under this License with respect to
the covered work, and you disclaim any intention to limit operation or
modification of the work as a means of enforcing, against the work's
users, your or third parties' legal rights to forbid circumvention of
technological measures.

  4. Conveying Verbatim Copies.

  You may convey verbatim copies of the Program's source code as you
receive it, in any medium, provided that you conspicuously and
appropriately publish on each copy an appropriate copyright notice;
keep intact all notices stating that this License and any
non-permissive terms added in accord with section 7 apply to the code;
keep intact all notices of the absence of any warranty; and give all
recipients a copy of this License along with the Program.

  You may charge any price or no price for each copy that you convey,
and you may offer support or warranty protection for a fee.

  5. Conveying Modified Source Versions.

  You may convey a work based on the Program, or the modifications to
produce it from the Program, in the form of source code under the
terms of section 4, provided that you also meet all of these conditions:

    a) The work must carry prominent notices stating that you modified
    it, and giving a relevant date.

    b) The work must carry prominent notices stating that it is
    released under this License and any conditions added under section
    7.  This requirement modifies the requirement in section 4 to
    "keep intact all notices".

    c) You must license the entire work, as a whole, under this
    License to anyone who comes into possession of a copy.  This
    License will therefore apply, along with any applicable section 7
    additional terms, to the whole of the work, and all its parts,
    regardless of how they are packaged.  This License gives no
    permission to license the work in any other way, but it does not
    invalidate such permission if you have separately received it.

    d) If the work has interactive user interfaces, each must display
    Appropriate Legal Notices; however, if the Program has interactive
    interfaces that do not display Appropriate Legal Notices, your
    work need not make them do so.

  A compilation of a covered work with other separate and independent
works, which are not by their nature extensions of the covered work,
and which are not combined with it such as to form a larger program,
in or on a volume of a storage or distribution medium, is called an
"aggregate" if the compilation and its resulting copyright are not
used to limit the access or legal rights of the compilation's users
beyond what the individual works permit.  Inclusion of a covered work
in an aggregate does not cause this License to apply to the other
parts of the aggregate.

  6. Conveying Non-Source Forms.

  You may convey a covered work in object code form under the terms
of sections 4 and 5, provided that you also convey the
machine-readable Corresponding Source under the terms of this License,
in one of these ways:

    a) Convey the object code in, or embodied in, a physical product
    (including a physical distribution medium), accompanied by the
    Corresponding Source fixed on a durable physical medium
    customarily used for software interchange.

    b) Convey the object code in, or embodied in, a physical product
    (including a physical distribution medium), accompanied by a
    written offer, valid for at least three years and valid for as
    long as you offer spare parts or customer support for that product
    model, to give anyone who possesses the object code either (1) a
    copy of the Corresponding Source for all the software in the
    product that is covered by this License, on a durable physical
    medium customarily used for software interchange, for a price no
    more than your reasonable cost of physically performing this
    conveying of source, or (2) access to copy the
    Corresponding Source from a network server at no charge.

    c) Convey individual copies of the object code with a copy of the
    written offer to provide the Corresponding Source.  This
    alternative is allowed only occasionally and noncommercially, and
    only if you received the object code with such an offer, in accord
    with subsection 6b.

    d) Convey the object code by offering access from a designated
    place (gratis or for a charge), and offer equivalent access to the
    Corresponding Source in the same way through the same place at no
    further charge.  You need not require recipients to copy the
    Corresponding Source along with the object code.  If the place to
    copy the object code is a network server, the Corresponding Source
    may be on a different server (operated by you or a third party)
    that supports equivalent copying facilities, provided you maintain
    clear directions next to the object code saying where to find the
    Corresponding Source.  Regardless of what server hosts the
    Corresponding Source, you remain obligated to ensure that it is
    available for as long as needed to satisfy these requirements.

    e) Convey the object code using peer-to-peer transmission, provided
    you inform other peers where the object code and Corresponding
    Source of the work are being offered to the general public at no
    charge under subsection 6d.

  A separable portion of the object code, whose source code is excluded
from the Corresponding Source as a System Library, need not be
included in conveying the object code work.

  A "User Product" is either (1) a "consumer product", which means any
tangible personal property which is normally used for personal, family,
or household purposes, or (2) anything designed or sold for incorporation
into a dwelling.  In determining whether a product is a consumer product,
doubtful cases shall be resolved in favor of coverage.  For a particular
product received by a particular user, "normally used" refers to a
typical or common use of that class of product, regardless of the status
of the particular user or of the way in which the particular user
actually uses, or expects or is expected to use, the product.  A product
is a consumer product regardless of whether the product has substantial
commercial, industrial or non-consumer uses, unless such uses represent
the only significant mode of use of the product.

  "Installation Information" for a User Product means any methods,
procedures, authorization keys, or other information required to install
and execute modified versions of a covered work in that User Product from
a modified version of its Corresponding Source.  The information must
suffice to ensure that the continued functioning of the modified object
code is in no case prevented or interfered with solely because
modification has been made.

  If you convey an object code work under this section in, or with, or
specifically for use in, a User Product, and the conveying occurs as
part of a transaction in which the right of possession and use of the
User Product is transferred to the recipient in perpetuity or for a
fixed term (regardless of how the transaction is characterized), the
Corresponding Source conveyed under this section must be accompanied
by the Installation Information.  But this requirement does not apply
if neither you nor any third party retains the ability to install
modified object code on the User Product (for example, the work has
been installed in ROM).

  The requirement to provide Installation Information does not include a
requirement to continue to provide support service, warranty, or updates
for a work that has been modified or installed by the recipient, or for
the User Product in which it has been modified or installed.  Access to a
network may be denied when the modification itself materially and
adversely affects the operation of the network or violates the rules and
protocols for communication across the network.

  Corresponding Source conveyed, and Installation Information provided,
in accord with this section must be in a format that is publicly
documented (and with an implementation available to the public in
source code form), and must require no special password or key for
unpacking, reading or copying.

  7. Additional Terms.

  "Additional permissions" are terms that supplement the terms of this
License by making exceptions from one or more of its conditions.
Additional permissions that are applicable to the entire Program shall
be treated as though they were included in this License, to the extent
that they are valid under applicable law.  If additional permissions
apply only to part of the Program, that part may be used separately
under those permissions, but the entire Program remains governed by
this License without regard to the additional permissions.

  When you convey a copy of a covered work, you may at your option
remove any additional permissions from that copy, or from any part of
it.  (Additional permissions may be written to require their own
removal in certain cases when you modify the work.)  You may place
additional permissions on material, added by you to a covered work,
for which you have or can give appropriate copyright permission.

  Notwithstanding any other provision of this License, for material you
add to a covered work, you may (if authorized by the copyright holders of
that material) supplement the terms of this License with terms:

    a) Disclaiming warranty or limiting liability differently from the
    terms of sections 15 and 16 of this License; or

    b) Requiring preservation of specified reasonable legal notices or
    author attributions in that material or in the Appropriate Legal
    Notices displayed by works containing it; or

    c) Prohibiting misrepresentation of the origin of that material, or
    requiring that modified versions of such material be marked in
    reasonable ways as different from the original version; or

    d) Limiting the use for publicity purposes of names of licensors or
    authors of the material; or

    e) Declining to grant rights under trademark law for use of some
    trade names, trademarks, or service marks; or

    f) Requiring indemnification of licensors and authors of that
    material by anyone who conveys the material (or modified versions of
    it) with contractual assumptions of liability to the recipient, for
    any liability that these contractual assumptions directly impose on
    those licensors and authors.

  All other non-permissive additional terms are considered "further
restrictions" within the meaning of section 10.  If the Program as you
received it, or any part of it, contains a notice stating that it is
governed by this License along with a term that is a further
restriction, you may remove that term.  If a license document contains
a further restriction but permits relicensing or conveying under this
License, you may add to a covered work material governed by the terms
of that license document, provided that the further restriction does
not survive such relicensing or conveying.

  If you add terms to a covered work in accord with this section, you
must place, in the relevant source files, a statement of the
additional terms that apply to those files, or a notice indicating
where to find the applicable terms.

  Additional terms, permissive or non-permissive, may be stated in the
form of a separately written license, or stated as exceptions;
the above requirements apply either way.

  8. Termination.

  You may not propagate or modify a covered work except as expressly
provided under this License.  Any attempt otherwise to propagate or
modify it is void, and will automatically terminate your rights under
this License (including any patent licenses granted under the third
paragraph of section 11).

  However, if you cease all violation of this License, then your
license from a particular copyright holder is reinstated (a)
provisionally, unless and until the copyright holder explicitly and
finally terminates your license, and (b) permanently, if the copyright
holder fails to notify you of the violation by some reasonable means
prior to 60 days after the cessation.

  Moreover, your license from a particular copyright holder is
reinstated permanently if the copyright holder notifies you of the
violation by some reasonable means, this is the first time you have
received notice of violation of this License (for any work) from that
copyright holder, and you cure the violation prior to 30 days after
your receipt of the notice.

  Termination of your rights under this section does not terminate the
licenses of parties who have received copies or rights from you under
this License.  If your rights have been terminated and not permanently
reinstated, you do not qualify to receive new licenses for the same
material under section 10.

  9. Acceptance Not Required for Having Copies.

  You are not required to accept this License in order to receive or
run a copy of the Program.  Ancillary propagation of a covered work
occurring solely as a consequence of using peer-to-peer transmission
to receive a copy likewise does not require acceptance.  However,
nothing other than this License grants you permission to propagate or
modify any covered work.  These actions infringe copyright if you do
not accept this License.  Therefore, by modifying or propagating a
covered work, you indicate your acceptance of this License to do so.

  10. Automatic Licensing of Downstream Recipients.

  Each time you convey a covered work, the recipient automatically
receives a license from the original licensors, to run, modify and
propagate that work, subject to this License.  You are not responsible
for enforcing compliance by third parties with this License.

  An "entity transaction" is a transaction transferring control of an
organization, or substantially all assets of one, or subdividing an
organization, or merging organizations.  If propagation of a covered
work results from an entity transaction, each party to that
transaction who receives a copy of the work also receives whatever
licenses to the work the party's predecessor in interest had or could
give under the previous paragraph, plus a right to possession of the
Corresponding Source of the work from the predecessor in interest, if
the predecessor has it or can get it with reasonable efforts.

  You may not impose any further restrictions on the exercise of the
rights granted or affirmed under this License.  For example, you may
not impose a license fee, royalty, or other charge for exercise of
rights granted under this License, and you may not initiate litigation
(including a cross-claim or counterclaim in a lawsuit) alleging that
any patent claim is infringed by making, using, selling, offering for
sale, or importing the Program or any portion of it.

  11. Patents.

  A "contributor" is a copyright holder who authorizes use under this
License of the Program or a work on which the Program is based.  The
work thus licensed is called the contributor's "contributor version".

  A contributor's "essential patent claims" are all patent claims
owned or controlled by the contributor, whether already acquired or
hereafter acquired, that would be infringed by some manner, permitted
by this License, of making, using, or selling its contributor version,
but do not include claims that would be infringed only as a
consequence of further modification of the contributor version.  For
purposes of this definition, "control" includes the right to grant
patent sublicenses in a manner consistent with the requirements of
this License.

  Each contributor grants you a non-exclusive, worldwide, royalty-free
patent license under the contributor's essential patent claims, to
make, use, sell, offer for sale, import and otherwise run, modify and
propagate the contents of its contributor version.

  In the following three paragraphs, a "patent license" is any express
agreement or commitment, however denominated, not to enforce a patent
(such as an express permission to practice a patent or covenant not to
sue for patent infringement).  To "grant" such a patent license to a
party means to make such an agreement or commitment not to enforce a
patent against the party.

  If you convey a covered work, knowingly relying on a patent license,
and the Corresponding Source of the work is not available for anyone
to copy, free of charge and under the terms of this License, through a
publicly available network server or other readily accessible means,
then you must either (1) cause the Corresponding Source to be so
available, or (2) arrange to deprive yourself of the benefit of the
patent license for this particular work, or (3) arrange, in a manner
consistent with the requirements of this License, to extend the patent
license to downstream recipients.  "Knowingly relying" means you have
actual knowledge that, but for the patent license, your conveying the
covered work in a country, or your recipient's use of the covered work
in a country, would infringe one or more identifiable patents in that
country that you have reason to believe are valid.

  If, pursuant to or in connection with a single transaction or
arrangement, you convey, or propagate by procuring conveyance of, a
covered work, and grant a patent license to some of the parties
receiving the covered work authorizing them to use, propagate, modify
or convey a specific copy of the covered work, then the patent license
you grant is automatically extended to all recipients of the covered
work and works based on it.

  A patent license is "discriminatory" if it does not include within
the scope of its coverage, prohibits the exercise of, or is
conditioned on the non-exercise of one or more of the rights that are
specifically granted under this License.  You may not convey a covered
work if you are a party to an arrangement with a third party that is
in the business of distributing software, under which you make payment
to the third party based on the extent of your activity of conveying
the work, and under which the third party grants, to any of the
parties who would receive the covered work from you, a discriminatory
patent license (a) in connection with copies of the covered work
conveyed by you (or copies made from those copies), or (b) primarily
for and in connection with specific products or compilations that
contain the covered work, unless you entered into that arrangement,
or that patent license was granted, prior to 28 March 2007.

  Nothing in this License shall be construed as excluding or limiting
any implied license or other defenses to infringement that may
otherwise be available to you under applicable patent law.

  12. No Surrender of Others' Freedom.

  If conditions are imposed on you (whether by court order, agreement or
otherwise) that contradict the conditions of this License, they do not
excuse you from the conditions of this License.  If you cannot convey a
covered work so as to satisfy simultaneously your obligations under this
License and any other pertinent obligations, then as a consequence you may
not convey it at all.  For example, if you agree to terms that obligate you
to collect a royalty for further conveying from those to whom you convey
the Program, the only way you could satisfy both those terms and this
License would be to refrain entirely from conveying the Program.

  13. Remote Network Interaction; Use with the GNU General Public License.

  Notwithstanding any other provision of this License, if you modify the
Program, your modified version must prominently offer all users
interacting with it remotely through a computer network (if your version
supports such interaction) an opportunity to receive the Corresponding
Source of your version by providing access to the Corresponding Source
from a network server at no charge, through some standard or customary
means of facilitating copying of software.  This Corresponding Source
shall include the Corresponding Source for any work covered by version 3
of the GNU General Public License that is incorporated pursuant to the
following paragraph.

  Notwithstanding any other provision of this License, you have
permission to link or combine any covered work with a work licensed
under version 3 of the GNU General Public License into a single
combined work, and to convey the resulting work.  The terms of this
License will continue to apply to the part which is the covered work,
but the work with which it is combined will remain governed by version
3 of the GNU General Public License.

  14. Revised Versions of this License.

  The Free Software Foundation may publish revised and/or new versions of
the GNU Affero General Public License from time to time.  Such new versions
will be similar in spirit to the present version, but may differ in detail to
address new problems or concerns.

  Each version is given a distinguishing version number.  If the
Program specifies that a certain numbered version of the GNU Affero General
Public License "or any later version" applies to it, you have the
option of following the terms and conditions either of that numbered
version or of any later version published by the Free Software
Foundation.  If the Program does not specify a version number of the
GNU Affero General Public License, you may choose any version ever published
by the Free Software Foundation.

  If the Program specifies that a proxy can decide which future
versions of the GNU Affero General Public License can be used, that proxy's
public statement of acceptance of a version permanently authorizes you
to choose that version for the Program.

  Later license versions may give you additional or different
permissions.  However, no additional obligations are imposed on any
author or copyright holder as a result of your choosing to follow a
later version.

  15. Disclaimer of Warranty.

  THERE IS NO WARRANTY FOR THE PROGRAM, TO THE EXTENT PERMITTED BY
APPLICABLE LAW.  EXCEPT WHEN OTHERWISE STATED IN WRITING THE COPYRIGHT
HOLDERS AND/OR OTHER PARTIES PROVIDE THE PROGRAM "AS IS" WITHOUT WARRANTY
OF ANY KIND, EITHER EXPRESSED OR IMPLIED, INCLUDING, BUT NOT LIMITED TO,
THE IMPLIED WARRANTIES OF MERCHANTABILITY AND FITNESS FOR A PARTICULAR
PURPOSE.  THE ENTIRE RISK AS TO THE QUALITY AND PERFORMANCE OF THE PROGRAM
IS WITH YOU.  SHOULD THE PROGRAM PROVE DEFECTIVE, YOU ASSUME THE COST OF
ALL NECESSARY SERVICING, REPAIR OR CORRECTION.

  16. Limitation of Liability.

  IN NO EVENT UNLESS REQUIRED BY APPLICABLE LAW OR AGREED TO IN WRITING
WILL ANY COPYRIGHT HOLDER, OR ANY OTHER PARTY WHO MODIFIES AND/OR CONVEYS
THE PROGRAM AS PERMITTED ABOVE, BE LIABLE TO YOU FOR DAMAGES, INCLUDING ANY
GENERAL, SPECIAL, INCIDENTAL OR CONSEQUENTIAL DAMAGES ARISING OUT OF THE
USE OR INABILITY TO USE THE PROGRAM (INCLUDING BUT NOT LIMITED TO LOSS OF
DATA OR DATA BEING RENDERED INACCURATE OR LOSSES SUSTAINED BY YOU OR THIRD
PARTIES OR A FAILURE OF THE PROGRAM TO OPERATE WITH ANY OTHER PROGRAMS),
EVEN IF SUCH HOLDER OR OTHER PARTY HAS BEEN ADVISED OF THE POSSIBILITY OF
SUCH DAMAGES.

  17. Interpretation of Sections 15 and 16.

  If the disclaimer of warranty and limitation of liability provided
above cannot be given local legal effect according to their terms,
reviewing courts shall apply local law that most closely approximates
an absolute waiver of all civil liability in connection with the
Program, unless a warranty or assumption of liability accompanies a
copy of the Program in return for a fee.

                     END OF TERMS AND CONDITIONS

            How to Apply These Terms to Your New Programs

  If you develop a new program, and you want it to be of the greatest
possible use to the public, the best way to achieve this is to make it
free software which everyone can redistribute and change under these terms.

  To do so, attach the following notices to the program.  It is safest
to attach them to the start of each source file to most effectively
state the exclusion of warranty; and each file should have at least
the "copyright" line and a pointer to where the full notice is found.

    <one line to give the program's name and a brief idea of what it does.>
    Copyright (C) <year>  <name of author>

    This program is free software: you can redistribute it and/or modify
    it under the terms of the GNU Affero General Public License as published by
    the Free Software Foundation, either version 3 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU Affero General Public License for more details.

    You should have received a copy of the GNU Affero General Public License
    along with this program.  If not, see <https://www.gnu.org/licenses/>.

Also add information on how to contact you by electronic and paper mail.

  If your software can interact with users remotely through a computer
network, you should also make sure that it provides a way for users to
get its source.  For example, if your program is a web application, its
interface could display a "Source" link that leads users to an archive
of the code.  There are many ways you could offer source, and different
solutions will be better for different programs; see section 13 for the
specific requirements.

  You should also get your employer (if you work as a programmer) or school,
if any, to sign a "copyright disclaimer" for the program, if necessary.
For more information on this, and how to apply and follow the GNU AGPL, see
<https://www.gnu.org/licenses/>.
*/

date_default_timezone_set('UTC');
const PRESSURE_RELEASE = 'v1.1.0';
const PRESSURE_DEFAULT_ACCENT = 'sky';
const PRESSURE_ICON_VERSION = 2;
const PRESSURE_ACCENTS = ['brand','sky','orange','violet','pink','red','teal','gold'];
const PRESSURE_DOSE_PERIODS = ['morning','day','evening'];
const PRESSURE_STATS_CARDS_VERSION = 2;
const PRESSURE_STATS_CARDS = [
    'morningEvening'=>['Утро и вечер','sun','gold'],
    'pressure'=>['Давление и приёмы','pressureGauge','brand'],
    'pulse'=>['Пульс','heart','sky'],
    'comparison'=>['Замеры до и после','pill','violet'],
    'doseUsage'=>['Приём лекарств','pill','violet'],
    'calendar'=>['Календарь наблюдений','calendar','sky'],
];

function pressureLanguage(): string
{
    static $language;
    if ($language !== null) return $language;
    $supported = ['ru','en','lv'];
    $requested = $_GET['lang'] ?? '';
    if (in_array($requested, $supported, true)) {
        if (($_GET['worker'] ?? '') !== '1') {
            setcookie('pressure_language', $requested, [
                'expires'=>time()+31536000,'path'=>'/','httponly'=>true,'samesite'=>'Lax',
                'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off',
            ]);
        }
        return $language=$requested;
    }
    foreach (['pressure_language','mm_language'] as $cookie) {
        $saved=$_COOKIE[$cookie]??'';
        if (in_array($saved,$supported,true)) return $language=$saved;
    }
    $language='ru';
    $best=0;
    foreach (explode(',',substr($_SERVER['HTTP_ACCEPT_LANGUAGE']??'',0,512)) as $candidate) {
        [$locale,$quality]=array_pad(explode(';',$candidate,2),2,'');
        $code=explode('-',strtolower(trim($locale)),2)[0];
        $weight=preg_match('/^\s*q=(0(?:\.\d+)?|1(?:\.0+)?)\s*$/iD',$quality,$match)?(float)$match[1]:($quality===''?1:0);
        if ($weight>$best && in_array($code,$supported,true)) {
            $best=$weight;
            $language=$code;
        }
    }
    return $language;
}

function pressureTranslations(): array
{
    static $dictionary;
    $lang=pressureLanguage();
    if ($lang==='ru') return [];
    $dictionary ??= json_decode(<<<'TRANSLATIONS'
{
  "en": {
    "Утро и вечер": "Morning and evening",
    "Давление и приёмы": "Blood pressure and doses",
    "Пульс": "Pulse",
    "Замеры до и после": "Measurements before and after",
    "Календарь наблюдений": "Observation calendar",
    "Приём лекарств": "Medication intake",
    "Записано приёмов": "Recorded doses",
    "Количество лекарства": "Amount taken",
    "Приёмы": "Doses",
    "Количество": "Amount",
    "Количество доступно для одного препарата, если все дозы указаны в одной единице.": "Amounts are available for one medicine when all doses use the same unit.",
    "Нажмите на столбец, чтобы увидеть записи.": "Tap a bar to see the records.",
    "По дням": "By day",
    "По 7 дней": "In 7-day groups",
    "Нет записей о приёме": "No doses recorded",
    "таб.": "tablets",
    "капс.": "capsules",
    "кап.": "drops",
    "мг": "mg",
    "г": "g",
    "мкг": "µg",
    "мл": "mL",
    "Для журнала давления требуется HTTPS.": "The blood pressure diary requires HTTPS.",
    "Дневник давления": "Blood pressure diary",
    "Пора заглянуть в дневник.": "It’s time to check your diary.",
    "Давление": "Blood pressure",
    "Хранилище заполнено.": "Storage is full.",
    "Проверьте настройку автовхода.": "Check the remembered sign-in setting.",
    "Проверьте длину полей.": "Check the length of the fields.",
    "Проверьте цифры с тонометра.": "Check the values from the blood pressure monitor.",
    "Выберите тип записи.": "Choose the entry type.",
    "Браузер передал неизвестный часовой пояс.": "The browser supplied an unknown time zone.",
    "Проверьте дату и время в выбранном часовом поясе.": "Check the date and time in the selected time zone.",
    "Время не совпадает с часовым поясом устройства. Проверьте настройку часов.": "The time does not match the device’s time zone. Check the clock settings.",
    "Добавьте не более десяти меток.": "Add up to ten tags.",
    "Укажите препарат и принятую дозу.": "Enter the medicine and the dose taken.",
    "Верхнее давление должно быть больше нижнего.": "Systolic pressure must be higher than diastolic pressure.",
    "Укажите название препарата и проверьте дозу.": "Enter the medicine name and check the dose.",
    "Препарат не найден.": "Medicine not found.",
    "Проверьте список блоков статистики.": "Check the list of statistics cards.",
    "Проверьте настройки напоминаний.": "Check the reminder settings.",
    "Укажите время утреннего и вечернего напоминаний.": "Enter a time for the morning and evening reminders.",
    "Утреннее напоминание должно быть раньше вечернего.": "The morning reminder must be earlier than the evening reminder.",
    "Проверьте настройку замера после приёма.": "Check the measurement reminder after the dose.",
    "Укажите интервал повторного замера от 1 до 480 минут.": "Enter a follow-up interval from 1 to 480 minutes.",
    "Служба push-уведомлений этого браузера не поддерживается.": "This browser’s push notification service is unsupported.",
    "Подписка на уведомления не найдена.": "Notification subscription not found.",
    "Часовой пояс устройства недоступен.": "The device’s time zone is unavailable.",
    "Не удалось определить адрес приложения.": "Could not determine the app address.",
    "Сначала откройте настройки push-уведомлений.": "Open the push notification settings first.",
    "Слишком много устройств. Отключите уведомления на одном из них.": "Too many devices. Turn off notifications on one of them.",
    "Сначала включите уведомления на этом устройстве.": "Enable notifications on this device first.",
    "Повторите проверку через 30 секунд.": "Try again in 30 seconds.",
    "Логин должен содержать 3–40 латинских букв, цифр, точек, подчёркиваний или дефисов.": "Use 3–40 Latin letters, digits, periods, underscores or hyphens for the username.",
    "Укажите имя до 60 символов.": "Enter a name of up to 60 characters.",
    "Проверьте пароль.": "Check your password.",
    "Придумайте пароль из 10 или более символов.": "Choose a password with at least 10 characters.",
    "Слишком много попыток. Попробуйте позже.": "Too many attempts. Try again later.",
    "Регистрация закрыта.": "Registration is closed.",
    "Этот логин уже занят.": "This username is already taken.",
    "Неверный логин или пароль.": "Incorrect username or password.",
    "Проверьте настройку регистрации.": "Check the registration setting.",
    "Войдите с аккаунтом MyWorld.": "Sign in with your MyWorld account.",
    "Режим аккаунтов уже включён. Обновите страницу.": "Account mode is already enabled. Refresh the page.",
    "Общий доступ к дневнику недоступен.": "This shared diary is unavailable.",
    "Права доступа изменились. Обновите дневник.": "Access permissions changed. Refresh the diary.",
    "Текущий пароль неверен.": "The current password is incorrect.",
    "Укажите имя до 64 символов.": "Enter a name of up to 64 characters.",
    "Откройте настройки своего дневника.": "Open the settings for your own diary.",
    "Требуется доступ администратора MyWorld.": "MyWorld administrator access is required.",
    "Пароли не совпадают.": "The passwords do not match.",
    "Выберите аккаунт пользователя для смены пароля.": "Choose a user account to reset its password.",
    "Управляйте аккаунтом в MyWorld Money.": "Manage your account in MyWorld Money.",
    "Требуется доступ администратора.": "Administrator access is required.",
    "Аккаунт недоступен.": "This account is unavailable.",
    "Подтвердите удаление аккаунта и его дневника.": "Confirm deletion of the account and its diary.",
    "Настройка доступна администратору MyWorld.": "Only the MyWorld administrator can change this setting.",
    "Этот дневник уже связан с аккаунтом MyWorld.": "This diary is already linked to a MyWorld account.",
    "Старый дневник недоступен.": "The old diary is unavailable.",
    "В новом дневнике уже есть данные. Привязка доступна только для пустого дневника.": "The new diary already contains data. Only an empty diary can be linked.",
    "Старый дневник уже связан с аккаунтом.": "The old diary is already linked to an account.",
    "Общий доступ недоступен.": "Shared access is unavailable.",
    "Откройте свой дневник, чтобы управлять доступом.": "Open your own diary to manage access.",
    "Управляйте аккаунтами в MyWorld Money.": "Manage accounts in MyWorld Money.",
    "Настройка доступна администратору.": "Only the administrator can change this setting.",
    "Проверьте настройки регистрации.": "Check the registration settings.",
    "Некорректная ссылка приглашения.": "The invitation link is invalid.",
    "Это ссылка на ваш дневник.": "This is a link to your own diary.",
    "Ссылка отозвана или уже использована.": "The link was revoked or already used.",
    "Укажите понятное название приглашения.": "Give the invitation a clear name.",
    "Выберите уровень доступа.": "Choose the access level.",
    "Приглашение не найдено.": "Invitation not found.",
    "Название должно помещаться в одну строку (до 60 символов).": "Enter a single-line title of up to 60 characters.",
    "Проверьте настройки.": "Check the settings.",
    "Сессия устарела. Обновите страницу.": "Your session has expired. Refresh the page.",
    "Файл слишком большой.": "The file is too large.",
    "Некорректная запись.": "The entry is invalid.",
    "Аккаунт изменился. Обновите страницу.": "The account changed. Refresh the page.",
    "Это действие доступно владельцу дневника.": "Only the diary owner can perform this action.",
    "Дата и время записи": "Entry date and time",
    "Тип": "Type",
    "Верхнее": "Systolic",
    "Нижнее": "Diastolic",
    "Препарат": "Medicine",
    "Доза": "Dose",
    "Метки": "Tags",
    "Заметка": "Note",
    "Часовой пояс": "Time zone",
    "Время UTC": "UTC time",
    "Измерение": "Measurement",
    "Приём": "Dose taken",
    "Действие недоступно.": "This action is unavailable.",
    "Неверный пароль или слишком много попыток. Попробуйте позже.": "Incorrect password or too many attempts. Try again later.",
    "Журнал изменился в другом окне. Обновите страницу и повторите.": "The diary changed in another window. Refresh the page and try again.",
    "Запись не найдена.": "Entry not found.",
    "Запись уже удалена.": "The entry has already been deleted.",
    "Препарат недоступен. Выберите его из справочника.": "This medicine is unavailable. Select it from the medicine list.",
    "Это напоминание уже закрыто.": "This reminder has already been dismissed.",
    "Это название уже есть в справочнике. Проверьте также архив.": "This name is already in the medicine list. Check the archive as well.",
    "Выберите JSON-копию дневника давления.": "Choose a JSON backup of the blood pressure diary.",
    "В копии есть некорректная запись.": "The backup contains an invalid entry.",
    "В копии есть некорректная метка.": "The backup contains an invalid tag.",
    "Некорректный справочник лекарств.": "The medicine list is invalid.",
    "В копии не найден препарат, связанный с приёмом.": "The backup does not contain the medicine linked to a dose.",
    "Войдите в журнал.": "Sign in to the diary.",
    "Некорректные данные.": "The data is invalid.",
    "Журнал недоступен. Проверьте права на закрытую папку данных.": "The diary is unavailable. Check the permissions on the private data directory.",
    "Исходный код · AGPL‑3.0": "Source code · AGPL‑3.0",
    "Выберите дату": "Choose a date",
    "Сохранить": "Save",
    "Все": "All",
    "Закрыть": "Close",
    "Готово": "Done",
    "Выберите вариант": "Choose an option",
    "Ничего не найдено.": "Nothing found.",
    "Поиск по списку": "Search options",
    "Обновление…": "Refreshing…",
    "Данные обновлены.": "Data refreshed.",
    "Не удалось обновить данные.": "Could not refresh data.",
    "Потяните вниз, чтобы обновить": "Pull down to refresh",
    "Отпустите для обновления": "Release to refresh",
    "Все записи": "All entries",
    "Измерения": "Measurements",
    "Лекарства": "Medicines",
    "ч": "h",
    "Тёмная": "Dark",
    "Светлая": "Light",
    "Как в системе": "System",
    "Лайм": "Lime",
    "Голубой": "Sky blue",
    "Оранжевый": "Orange",
    "Фиолетовый": "Purple",
    "Розовый": "Pink",
    "Красный": "Red",
    "Бирюзовый": "Teal",
    "Жёлтый": "Yellow",
    "Откройте страницу в Safari и нажмите «Поделиться».": "Open this page in Safari and tap Share.",
    "Выберите «На экран Домой».": "Choose Add to Home Screen.",
    "Включите «Открывать как веб-приложение», если есть такой пункт, и нажмите «Добавить».": "Enable Open as Web App if offered, then tap Add.",
    "Откройте страницу в Chrome и нажмите ⋮.": "Open this page in Chrome and tap ⋮.",
    "Выберите «Установить приложение» или «Добавить на главный экран».": "Choose Install app or Add to Home screen.",
    "Установить приложение": "Install app",
    "Дневник давления на главном экране": "Pressure diary on your Home Screen",
    "Открывайте дневник одним касанием.": "Open your blood pressure diary with one tap.",
    "Установить": "Install",
    "Дневник на главном экране": "Open the diary from your home screen",
    "Для чтения и сохранения записей нужно подключение к вашему серверу.": "An internet connection to your server is required to read and save entries.",
    "Запрос не выполнен.": "The request could not be completed.",
    "Фильтр по метке": "Filter by tag",
    "Пульс не записан": "No pulse recorded",
    "уд/мин": "bpm",
    "мм рт. ст.": "mmHg",
    "Создать журнал": "Create diary",
    "Создать аккаунт": "Create account",
    "Войти в старый дневник": "Sign in to the old diary",
    "Войти": "Sign in",
    "Создайте пароль для своего журнала": "Create a password for your diary",
    "Вход с аккаунтом MyWorld": "Sign in with your MyWorld account",
    "Давление, пульс и лекарства": "Blood pressure, pulse and medicines",
    "Войдите в свой аккаунт, чтобы принять приглашение.": "Sign in to your account to accept the invitation.",
    "Новый пароль": "New password",
    "Пароль": "Password",
    "Оставаться в системе на этом устройстве 30 дней": "Keep me signed in on this device for 30 days",
    "Вернуться ко входу": "Back to sign-in",
    "Войти с аккаунтом MyWorld": "Sign in with MyWorld",
    "Предыдущая неделя": "Previous week",
    "Неделя с": "Week of",
    "Эта неделя": "This week",
    "Следующая неделя": "Next week",
    "· записей": "· Entries",
    "Сегодня": "Today",
    "Записи за день": "Entries for the day",
    "Настройки": "Settings",
    "Последнее измерение": "Latest measurement",
    "мм рт. ст. ·": "mmHg ·",
    "Добавьте первое измерение": "Add your first measurement",
    "Пульс ·": "Pulse ·",
    "Последний приём ·": "Latest dose ·",
    "Приём лекарства": "Medicine dose",
    "Последние записи": "Recent entries",
    "Записей пока нет.": "No entries yet.",
    "Подходящих записей нет.": "No matching entries.",
    "История": "History",
    "Измерения и приёмы": "Measurements and doses",
    "Поиск": "Search",
    "Препарат, метка или заметка": "Medicine, tag or note",
    "Метка": "Tag",
    "Все метки": "All tags",
    "Показать все даты": "Show all dates",
    "мм рт. ст. · ориентир верхнего": "mmHg · systolic reference",
    "Среднее за период ·": "Average for the period ·",
    "замер": "reading",
    "замера": "readings",
    "замеров": "readings",
    "График давления и приёмов": "Blood pressure and doses",
    "Нажмите на точку, чтобы открыть запись. Кольцом отмечены записи с заметкой.": "Tap a point to open its entry. A ring marks entries with notes.",
    "При большом числе записей график показывает выборку.": "When there are many entries, the chart shows a sample.",
    "За период записей пока нет.": "No entries for this period.",
    "· Пульс": "· Pulse",
    "Среднее ·": "Average ·",
    "График пульса": "Pulse chart",
    "На графике показана выборка записей.": "The chart shows a sample of entries.",
    "За период пульс не записывали.": "No pulse readings for this period.",
    "утро": "morning",
    "вечер": "evening",
    "Утро": "Morning",
    "Вечер": "Evening",
    "Какие замеры входят в график?": "Which measurements are included?",
    "Утренние — с 04:00 до 11:59, вечерние — с 16:00 до 23:59 по времени записи. Метки «утро» и «вечер» позволяют указать группу вручную.": "Morning readings run from 04:00 to 11:59 and evening readings from 16:00 to 23:59, based on the time recorded. Use the “morning” or “evening” tag to choose a group manually.",
    "Утренних и вечерних замеров за период пока нет.": "No morning or evening measurements for this period.",
    "Нет замеров": "No measurements",
    "Предыдущий день с замерами": "Previous day with measurements",
    "Следующий день с замерами": "Next day with measurements",
    "Средние значения за выбранный период": "Averages for the selected period",
    "Сравнение утренних и вечерних замеров": "Morning and evening measurements",
    "Каждая точка показывает среднее за утро или вечер одного дня. Нажмите на точку, чтобы посмотреть этот день.": "Each point shows the morning or evening average for one day. Tap a point to see that day.",
    "другие замеры": "other measurements",
    "приёмы": "doses",
    "из": "of",
    "Дни выбранного периода": "Days in the selected period",
    "Пн": "Mon",
    "Вт": "Tue",
    "Ср": "Wed",
    "Чт": "Thu",
    "Пт": "Fri",
    "Сб": "Sat",
    "Вс": "Sun",
    "Другой замер": "Other measurement",
    "Записаны в то же время": "Recorded at the same time",
    "Другие приёмы рядом с замерами": "Other doses near the measurements",
    "мин": "min",
    "Нет замера за": "No measurement within",
    "Замер в минуту приёма ·": "Measurement in the same minute as the dose ·",
    ". Порядок записей неясен.": ". The order of the entries is unclear.",
    "Пар для графика ·": "Pairs shown ·",
    "Без замера после": "No measurement after the dose",
    "Без замера до": "No measurement before the dose",
    "Замер в минуту приёма": "Measurement in the same minute as the dose",
    "Другой приём между замерами": "Another dose between measurements",
    "Давление до и после приёма": "Blood pressure before and after a dose",
    "До приёма": "Before the dose",
    "После приёма": "After the dose",
    "Линия соединяет два замера одного приёма. Точное время видно в списке ниже.": "The line connects two measurements for the same dose. The exact times appear in the list below.",
    "На графике показаны 60 пар из": "The chart shows 60 pairs out of",
    "мин · верхнее": "min · systolic",
    "· нижнее": "· diastolic",
    "Медиана · верхнее": "Median · systolic",
    "Медиана · нижнее": "Median · diastolic",
    "Изменение давления относительно замера до приёма": "Blood pressure change from the reading before the dose",
    "По горизонтали — минуты после приёма, по вертикали — разница с замером до приёма.": "The horizontal axis shows minutes after the dose. The vertical axis shows the difference from the reading before it.",
    "0 мин": "0 min",
    "мин после приёма": "min after the dose",
    "На графике показана равномерная выборка точек. Медиана рассчитана по всем подходящим парам.": "The chart shows an evenly spaced sample. The median uses all eligible pairs.",
    "До и после": "Before and after",
    "Разница": "Difference",
    "Выберите препарат и дозу, чтобы увидеть график.": "Choose a medicine and dose to see the chart.",
    "Для графика нужна пара замеров до и после без другого записанного приёма между ними.": "The chart needs a measurement before and after the dose, with no other recorded dose between them.",
    "Посмотреть замеры по приёмам": "View measurements by dose",
    "Все препараты": "All medicines",
    "Все дозы": "All doses",
    "Окно сравнения": "Comparison window",
    "За период приёмы лекарств не записывали.": "No doses recorded for this period.",
    "График показывает изменения между замерами. По ним нельзя определить, чем вызвано изменение.": "The chart shows changes between measurements. It cannot determine what caused those changes.",
    "Статистика": "Statistics",
    "Измерения и фактические приёмы": "Measurements and doses taken",
    "Настроить статистику": "Customize statistics",
    "Все блоки статистики скрыты.": "All statistics cards are hidden.",
    "Период статистики": "Statistics period",
    "Обычная доза ·": "Usual dose ·",
    "Доза задаётся при записи": "Enter the dose when logging",
    "Справочник препаратов": "Medicine list",
    "План приёма лекарств": "Medication plan",
    "Лекарства сегодня": "Today's medication",
    "{done} из {total} отмечено": "{done} of {total} recorded",
    "День": "Afternoon",
    "Не отмечено": "Unrecorded",
    "Отметить приём": "Record dose",
    "Отменить отметку": "Undo dose",
    "Приём отмечен": "Dose recorded",
    "Отметка отменена": "Dose undone",
    "Время дня": "Time of day",
    "Если приёмов одного препарата несколько, ручная запись засчитывается по времени: утро — до 12:00, день — до 17:00, затем вечер.": "If a medicine is scheduled more than once a day, manual records count by time: morning before noon, afternoon before 5 pm, then evening.",
    "Добавить приём в план": "Add a scheduled dose",
    "Включить план": "Turn on the plan",
    "Приостановить план": "Pause the plan",
    "План включён": "Plan is on",
    "План выключен": "Plan is off",
    "За последние 7 дней": "Last 7 days",
    "Удалить приём из плана?": "Remove this scheduled dose?",
    "Удалить из плана": "Remove from plan",
    "Укажите препарат, время дня и дозу.": "Select a medicine and time of day, and enter the dose.",
    "Проверьте план приёма лекарств.": "Check the medication plan.",
    "Этот приём уже есть в плане.": "This dose is already scheduled.",
    "Приём не найден в плане.": "The scheduled dose was not found.",
    "Обновите план на сегодня и повторите.": "Refresh today's schedule and try again.",
    "План приёма заполнен.": "The medication plan is full.",
    "Добавьте приём в план.": "Add a dose to the plan.",
    "В плане пока нет приёмов.": "No doses scheduled yet.",
    "Доза по плану": "Scheduled dose",
    "Добавить препарат": "Add medicine",
    "Записать приём:": "Log a dose of",
    "Добавьте препарат, чтобы записывать приём из списка.": "Add a medicine to log a dose from the list.",
    "Справочник пока пуст.": "The list is empty.",
    "Архив": "Archive",
    "Редактировать препарат": "Edit medicine",
    "Название препарата": "Medicine name",
    "Обычная доза (по желанию)": "Usual dose (optional)",
    "Например, 5 мг": "For example, 5 mg",
    "Комментарий к препарату": "Notes about this medicine",
    "Укажите свою обычную дозу только если хотите подставлять её в форму. При каждом приёме её можно исправить.": "Enter your usual dose if you want to prefill the form. You can change it when logging each dose.",
    "Выберите препарат": "Choose a medicine",
    "Приёмов за": "Doses in",
    "дн. ·": "days ·",
    "Записать приём": "Log a dose",
    "Редактировать": "Edit",
    "Вернуть в список": "Restore to list",
    "В архив": "Archive",
    "Просмотр и редактирование записей": "View and edit entries",
    "Только просмотр": "View only",
    "Имя": "Name",
    "Логин": "Username",
    "В настройки": "Back to Settings",
    "Аккаунты": "Accounts",
    "Отдельные дневники для каждого": "A personal diary for each user",
    "Ваш дневник станет аккаунтом администратора. Для входа будет использоваться новый логин и ваш прежний пароль.": "Your diary will become the administrator account. Use a new username and your existing password to sign in.",
    "Включить аккаунты": "Enable accounts",
    "Аккаунт": "Account",
    "Пароль аккаунта используется в MyWorld Money и в дневнике давления.": "Your account password works in both MyWorld Money and the blood pressure diary.",
    "Новые пользователи могут создать свой дневник.": "New users can create their own diary.",
    "Регистрация закрыта. Существующие аккаунты по-прежнему доступны.": "Registration is closed. Existing accounts can still sign in.",
    "· Администратор": "· Administrator",
    "· Ожидает удаления": "· Pending deletion",
    "Управление регистрацией": "Manage registration",
    "Аккаунты MyWorld": "MyWorld accounts",
    "Открытая регистрация": "Open registration",
    "Зарегистрировано аккаунтов ·": "Registered accounts ·",
    "Изменить доступ": "Change access",
    "Пользователи": "Users",
    "Текущий пароль": "Current password",
    "Повторите новый пароль": "Repeat new password",
    "Открыть регистрацию новых пользователей": "Open registration to new users",
    "У каждого пользователя будет свой дневник. Для доступа к вашему нужно отдельное приглашение.": "Each user gets a private diary. A separate invitation is needed to access yours.",
    "Включить": "Enable",
    "Общий доступ": "Sharing",
    "Доступен с аккаунтом MyWorld": "Available with a MyWorld account",
    "Сначала включите аккаунты": "Enable accounts first",
    "Открыть настройки аккаунтов": "Open account settings",
    "Приглашения и доступные дневники": "Invitations and shared diaries",
    "Мой дневник": "My diary",
    "Пригласить": "Invite",
    "Ожидает принятия": "Awaiting acceptance",
    "Вы пока никому не открывали доступ.": "You have not shared your diary yet.",
    "Поделились со мной": "Shared with me",
    "Общих дневников пока нет.": "No shared diaries yet.",
    "Ссылка-приглашение": "Invitation link",
    "Отправьте ссылку нужному человеку. После принятия она привязывается к его аккаунту.": "Send this link to the person you want to invite. After they accept, it is linked to their account.",
    "Ссылка": "Link",
    "Копировать ссылку": "Copy link",
    "Ссылка скопирована": "Link copied",
    "Принять приглашение?": "Accept invitation?",
    "Общий дневник появится в разделе «Общий доступ» вашего аккаунта.": "The diary will appear under Sharing in your account.",
    "Принять": "Accept",
    "Профиль": "Profile",
    "Напоминания о замерах": "Measurement reminders",
    "Утро и вечер ·": "Morning and evening ·",
    "По времени и после приёма": "Scheduled and after doses",
    "будильник уведомления звук push повторный замер после таблетки": "alarm notifications sound push follow-up measurement after medicine",
    "Интервал до и после приёма": "Time before and after a dose",
    "Выбрать видимые графики и блоки": "Choose charts and cards to show",
    "Как измерять дома": "Measuring at home",
    "Памятка по домашним измерениям": "A guide to home measurements",
    "Приложение": "App",
    "Внешний вид": "Appearance",
    "Размер текста": "Text size",
    "Экспорт PDF": "Export PDF",
    "Отчёт за выбранный период для печати": "Printable report for a selected period",
    "Отчёт дневника давления": "Blood pressure report",
    "Открыть отчёт": "Open report",
    "Начало периода": "Start date",
    "Конец периода": "End date",
    "Оставьте даты пустыми, чтобы включить все записи.": "Leave both dates blank to include all entries.",
    "Распечатать / сохранить PDF": "Print / Save as PDF",
    "Весь период": "All dates",
    "За этот период записей нет.": "There are no entries for this period.",
    "Метки и заметка": "Tags and notes",
    "Приёмы лекарств": "Medication log",
    "Проверьте даты отчёта.": "Check the report dates.",
    "Период с :date": "From :date",
    "Период по :date": "Through :date",
    "Обычный размер": "Default",
    "Крупный текст": "Large",
    "Название, тема и цвет акцента": "Name, theme and accent color",
    "Добавить ярлык на главный экран": "Add a home screen shortcut",
    "Аккаунт и доступ": "Account and access",
    "Пользователи MyWorld и смена паролей": "MyWorld users and password changes",
    "Регистрация и управление аккаунтами": "Registration and account management",
    "Аккаунт MyWorld": "MyWorld account",
    "Войти с логином от кошелька": "Sign in with your Money account",
    "Привязать старый дневник": "Link old diary",
    "Открывать прежние записи из аккаунта MyWorld": "Open previous entries with your MyWorld account",
    "Приглашения и общие дневники": "Invitations and shared diaries",
    "Данные": "Data",
    "Экспорт и резервные копии": "Export and backups",
    "CSV, копия JSON и восстановление": "CSV, JSON backup and restore",
    "бэкап": "backup",
    "Дневники": "Diaries",
    "Вернуться к своим записям": "Return to your own entries",
    "Общие дневники": "Shared diaries",
    "Дневники, к которым есть доступ": "Diaries shared with you",
    "Доступ": "Access",
    "Отказаться от доступа": "Leave shared diary",
    "Убрать этот дневник из списка общих": "Remove this diary from your shared list",
    "По запросу ничего не найдено.": "No matching settings.",
    "Логин ·": "Username ·",
    "Изменить имя": "Change name",
    "Изменить пароль": "Change password",
    "Автовход": "Remember sign-in",
    "Включён на этом устройстве": "On for this device",
    "Выключен на этом устройстве": "Off for this device",
    "запомнить вход пароль": "remember sign-in password",
    "Выйти": "Sign out",
    "Поиск по настройкам": "Search settings",
    "На главную": "Back to Home",
    "Утренний замер": "Morning measurement",
    "Вечерний замер": "Evening measurement",
    "Браузер не разрешил воспроизвести звук.": "The browser did not allow sound playback.",
    "Уведомления на этом устройстве": "Notifications on this device",
    "На iPhone или iPad добавьте дневник на экран «Домой» и откройте его по ярлыку.": "On iPhone or iPad, add the diary to your Home Screen, then open it from there.",
    "Для push требуется HTTPS и браузер с поддержкой уведомлений.": "Push notifications require HTTPS and a browser that supports notifications.",
    "Подготовка push не удалась.": "Could not set up push notifications.",
    "Проверяем настройки…": "Checking settings…",
    "Для отправки push на сервере нужны PHP cURL и OpenSSL.": "Push notifications require PHP cURL and OpenSSL on the server.",
    "Отключить push": "Disable push notifications",
    "Включить push": "Enable push notifications",
    "Тест push": "Test push notifications",
    "Серверный планировщик работает.": "The server scheduler is running.",
    "Для push при закрытом дневнике запускайте cron раз в минуту.": "For push notifications while the diary is closed, run the cron job once a minute.",
    "Cron через HTTPS": "HTTPS cron",
    "Только администратор может настроить cron.": "Only the administrator can configure cron.",
    "Создать ключ и команду": "Generate key and command",
    "Новый ключ заменит предыдущий. Скопируйте команду сразу после создания.": "A new key replaces the previous one. Copy the command when you generate it.",
    "Команда для планировщика": "Scheduler command",
    "Копировать команду": "Copy command",
    "Команда скопирована": "Command copied",
    "Вставьте команду в планировщик и выберите запуск каждую минуту.": "Paste the command into the scheduler and run it every minute.",
    "Выключить звук в дневнике": "Mute sounds in the diary",
    "Включить звук в дневнике": "Enable sounds in the diary",
    "Звук в открытом дневнике можно включить здесь. Звук системных уведомлений задаётся в настройках устройства.": "This controls sounds while the diary is open. System notification sounds are set on the device.",
    "Разрешите уведомления в настройках браузера или телефона.": "Allow notifications in your browser or phone settings.",
    "Тест отправлен в службу уведомлений.": "Test sent to the notification service.",
    "Время утреннего замера": "Morning measurement time",
    "Время вечернего замера": "Evening measurement time",
    "Напомнить через, в минутах": "Remind me after this many minutes",
    "Повторный замер после приёма": "Follow-up measurement after a dose",
    "Ежедневные замеры": "Daily measurements",
    "По местному времени устройства.": "Uses the device’s local time.",
    "Напомнить через": "Remind me after",
    "Укажите интервал, согласованный с врачом. Настройка применяется к новым записям о приёмах.": "Use the interval agreed with your doctor. This applies to newly recorded doses.",
    "· приём в": "· dose at",
    "· замер через": "· measure after",
    "Запланировано на": "Scheduled for",
    "Записать замер": "Log measurement",
    "Экспорт и резервное копирование": "Export and backup",
    "Экспорт CSV": "Export CSV",
    "Все записи для просмотра и передачи врачу": "All entries to review or share with your doctor",
    "Скачать резервную копию": "Download backup",
    "JSON с записями, справочником и настройками": "JSON with entries, medicines and settings",
    "Восстановить из JSON": "Restore from JSON",
    "Заменить текущий журнал резервной копией": "Replace the current diary with a backup",
    "Название": "Name",
    "Тема": "Theme",
    "Цвет акцента": "Accent color",
    "Этот интервал определяет, какие уже записанные измерения попадут в сравнение.": "This window determines which existing measurements are included in the comparison.",
    "Перед замером спокойно посидите 5 минут. Если врач не дал другую схему, запишите два показания с интервалом примерно в минуту.": "Sit quietly for 5 minutes before measuring. Unless your doctor gave you other instructions, record two readings about a minute apart.",
    "Памятка по домашнему измерению": "Home measurement guide",
    "Измерение давления": "Blood pressure measurement",
    "Фактический приём ·": "Dose taken ·",
    "Удалить": "Delete",
    "Убрать метку": "Remove tag",
    "Можно добавить до десяти меток.": "You can add up to ten tags.",
    "Метки получились слишком длинными.": "The tags are too long.",
    "Например, утро, после прогулки": "For example, morning, after a walk",
    "Ранее использованные метки": "Previously used tags",
    "Выбранные метки": "Selected tags",
    "Заметка к этому приёму": "Note about this dose",
    "Например, после пробуждения": "For example, after waking up",
    "Фактически принятая доза": "Dose taken",
    "Верхнее · мм рт. ст.": "Systolic · mmHg",
    "Нижнее · мм рт. ст.": "Diastolic · mmHg",
    "Пульс · уд/мин (по желанию)": "Pulse · bpm (optional)",
    "Изменить приём": "Edit dose",
    "Изменить измерение": "Edit measurement",
    "Новое измерение": "New measurement",
    "Дата": "Date",
    "Время": "Time",
    "Часовой пояс устройства ·": "Device time zone ·",
    "Подтвердить приём": "Confirm dose",
    "Дневник ·": "Diary ·",
    "Главная": "Home",
    "Добавить": "Add",
    "После привязки старые записи откроются в этом аккаунте MyWorld. Укажите пароль прежнего дневника.": "Linking opens earlier entries in this MyWorld account. Enter the password for your old diary.",
    "Пароль старого дневника": "Old diary password",
    "Привязать": "Link diary",
    "Регистрация": "Registration",
    "Разрешить создавать аккаунты": "Allow account creation",
    "Ваше имя": "Your name",
    "Новый пароль действует в обоих приложениях MyWorld.": "The new password works in both MyWorld apps.",
    "Выход из дневника удаляет сохранённый вход на этом устройстве.": "Signing out clears the remembered sign-in on this device.",
    "Задать новый пароль": "Set a new password",
    "Удалить аккаунт": "Delete account",
    "Новый пароль будет действовать в обоих приложениях. Пользователю потребуется войти заново.": "The new password works in both apps. The user will need to sign in again.",
    "Новый пароль ·": "New password ·",
    "Пароль администратора": "Administrator password",
    "Сменить пароль": "Change password",
    "Удалить аккаунт ·": "Delete account ·",
    "Удалить аккаунт и его дневник навсегда": "Permanently delete the account and its diary",
    "Поделиться дневником": "Share diary",
    "Для кого": "Who is it for?",
    "Например, для семьи": "For example, family",
    "Разрешить редактировать записи": "Allow editing entries",
    "По умолчанию доступ только для просмотра.": "Shared access is view-only by default.",
    "Создать ссылку": "Create link",
    "Доступ ·": "Access ·",
    "Отозвать доступ": "Revoke access",
    "Отозвать доступ?": "Revoke access?",
    "Приглашение и доступ к дневнику будут отозваны.": "The invitation and access to the diary will be revoked.",
    "Отозвать": "Revoke",
    "Отказаться от доступа?": "Leave shared diary?",
    "Дневник исчезнет из списка общих.": "This diary will disappear from your shared list.",
    "Отказаться": "Leave",
    "Приёмы в одно время": "Doses at the same time",
    "Добавить запись": "Add entry",
    "Давление и пульс": "Blood pressure and pulse",
    "Препарат и доза": "Medicine and dose",
    "Вернуть препарат": "Restore medicine",
    "Убрать в архив": "Move to archive",
    "История приёмов сохранится.": "Past doses will stay in your diary.",
    "Удалить запись?": "Delete entry?",
    "Запись будет удалена из журнала и статистики.": "This entry will be removed from the diary and statistics.",
    "Восстановить журнал": "Restore diary",
    "Резервная копия": "Backup",
    "Заменить текущие записи данными из этой копии": "Replace the current entries with data from this backup",
    "Восстановить": "Restore",
    "Выйти из журнала?": "Sign out of the diary?",
    "При следующем входе понадобится пароль.": "You will need your password to sign in again.",
    "Ещё замер": "Another measurement",
    "Часовой пояс устройства изменился. Откройте форму заново.": "The device’s time zone changed. Reopen the form and try again.",
    "Такого местного времени нет. Проверьте дату и время.": "That local time does not exist. Check the date and time.",
    "Подтвердите замену журнала.": "Confirm that you want to replace the diary.",
    "Выберите JSON-файл до 10 МБ.": "Choose a JSON file smaller than 10 MB.",
    "Файл содержит некорректный JSON.": "The file contains invalid JSON.",
    "Пароль обновлён": "Password updated",
    "Имя сохранено": "Name saved",
    "Аккаунт удалён": "Account deleted",
    "Настройка автовхода сохранена": "Remembered sign-in preference saved",
    "Старый дневник привязан": "Old diary linked",
    "Замер запланирован ·": "Measurement scheduled ·",
    "Сохранено": "Saved",
    "Запись удалена": "Entry deleted",
    "Журнал восстановлен": "Diary restored",
    "Обновляю приложение…": "Updating the app…",
    "Язык": "Language",
    "Версия приложения": "App version",
    "Загрузка…": "Loading…",
    "Основная навигация": "Main navigation",
    "Напоминание о замере": "Measurement reminder",
    "Push-служба не приняла уведомление (HTTP {status}).": "The push service rejected the notification (HTTP {status}).",
    "Push-служба не приняла уведомление (HTTP {status}, причина: {reason}).": "The push service rejected the notification (HTTP {status}, reason: {reason})."
  },
  "lv": {
    "Утро и вечер": "Rīts un vakars",
    "Давление и приёмы": "Asinsspiediens un zāļu devas",
    "Пульс": "Pulss",
    "Замеры до и после": "Mērījumi pirms un pēc",
    "Календарь наблюдений": "Novērojumu kalendārs",
    "Приём лекарств": "Zāļu lietošana",
    "Записано приёмов": "Reģistrētās devas",
    "Количество лекарства": "Lietotais zāļu daudzums",
    "Приёмы": "Devas",
    "Количество": "Daudzums",
    "Количество доступно для одного препарата, если все дозы указаны в одной единице.": "Daudzums pieejams vienām zālēm, ja visas devas norādītas vienā mērvienībā.",
    "Нажмите на столбец, чтобы увидеть записи.": "Pieskarieties stabiņam, lai skatītu ierakstus.",
    "По дням": "Pa dienām",
    "По 7 дней": "7 dienu grupās",
    "Нет записей о приёме": "Nav reģistrētu devu",
    "таб.": "tabl.",
    "капс.": "kaps.",
    "кап.": "pil.",
    "мг": "mg",
    "г": "g",
    "мкг": "µg",
    "мл": "ml",
    "Для журнала давления требуется HTTPS.": "Asinsspiediena dienasgrāmatai nepieciešams HTTPS.",
    "Дневник давления": "Asinsspiediena dienasgrāmata",
    "Пора заглянуть в дневник.": "Laiks ieskatīties dienasgrāmatā.",
    "Давление": "Asinsspiediens",
    "Хранилище заполнено.": "Krātuve ir pilna.",
    "Проверьте настройку автовхода.": "Pārbaudiet pierakstīšanās atcerēšanās iestatījumu.",
    "Проверьте длину полей.": "Pārbaudiet lauku garumu.",
    "Проверьте цифры с тонометра.": "Pārbaudiet asinsspiediena mērītāja rādījumus.",
    "Выберите тип записи.": "Izvēlieties ieraksta veidu.",
    "Браузер передал неизвестный часовой пояс.": "Pārlūks norādīja nezināmu laika joslu.",
    "Проверьте дату и время в выбранном часовом поясе.": "Pārbaudiet datumu un laiku izvēlētajā laika joslā.",
    "Время не совпадает с часовым поясом устройства. Проверьте настройку часов.": "Laiks neatbilst ierīces laika joslai. Pārbaudiet pulksteņa iestatījumus.",
    "Добавьте не более десяти меток.": "Pievienojiet ne vairāk kā desmit atzīmes.",
    "Укажите препарат и принятую дозу.": "Norādiet zāles un lietoto devu.",
    "Верхнее давление должно быть больше нижнего.": "Sistoliskajam spiedienam jābūt lielākam par diastolisko spiedienu.",
    "Укажите название препарата и проверьте дозу.": "Norādiet zāļu nosaukumu un pārbaudiet devu.",
    "Препарат не найден.": "Zāles nav atrastas.",
    "Проверьте список блоков статистики.": "Pārbaudiet statistikas kartīšu sarakstu.",
    "Проверьте настройки напоминаний.": "Pārbaudiet atgādinājumu iestatījumus.",
    "Укажите время утреннего и вечернего напоминаний.": "Norādiet rīta un vakara atgādinājumu laiku.",
    "Утреннее напоминание должно быть раньше вечернего.": "Rīta atgādinājumam jābūt agrāk par vakara atgādinājumu.",
    "Проверьте настройку замера после приёма.": "Pārbaudiet atgādinājuma iestatījumu mērījumam pēc devas.",
    "Укажите интервал повторного замера от 1 до 480 минут.": "Norādiet atkārtotā mērījuma intervālu no 1 līdz 480 minūtēm.",
    "Служба push-уведомлений этого браузера не поддерживается.": "Šī pārlūka pašpiegādes paziņojumu pakalpojums netiek atbalstīts.",
    "Подписка на уведомления не найдена.": "Paziņojumu abonements nav atrasts.",
    "Часовой пояс устройства недоступен.": "Ierīces laika josla nav pieejama.",
    "Не удалось определить адрес приложения.": "Neizdevās noteikt lietotnes adresi.",
    "Сначала откройте настройки push-уведомлений.": "Vispirms atveriet pašpiegādes paziņojumu iestatījumus.",
    "Слишком много устройств. Отключите уведомления на одном из них.": "Pārāk daudz ierīču. Izslēdziet paziņojumus vienā no tām.",
    "Сначала включите уведомления на этом устройстве.": "Vispirms ieslēdziet paziņojumus šajā ierīcē.",
    "Повторите проверку через 30 секунд.": "Mēģiniet vēlreiz pēc 30 sekundēm.",
    "Логин должен содержать 3–40 латинских букв, цифр, точек, подчёркиваний или дефисов.": "Lietotājvārdam izmantojiet 3–40 latīņu burtus, ciparus, punktus, pasvītrojumus vai defises.",
    "Укажите имя до 60 символов.": "Ievadiet vārdu līdz 60 rakstzīmēm.",
    "Проверьте пароль.": "Pārbaudiet paroli.",
    "Придумайте пароль из 10 или более символов.": "Izvēlieties paroli ar vismaz 10 rakstzīmēm.",
    "Слишком много попыток. Попробуйте позже.": "Pārāk daudz mēģinājumu. Mēģiniet vēlāk.",
    "Регистрация закрыта.": "Reģistrācija ir slēgta.",
    "Этот логин уже занят.": "Šis lietotājvārds jau ir aizņemts.",
    "Неверный логин или пароль.": "Nepareizs lietotājvārds vai parole.",
    "Проверьте настройку регистрации.": "Pārbaudiet reģistrācijas iestatījumu.",
    "Войдите с аккаунтом MyWorld.": "Ieejiet ar savu MyWorld kontu.",
    "Режим аккаунтов уже включён. Обновите страницу.": "Kontu režīms jau ir ieslēgts. Atjauniniet lapu.",
    "Общий доступ к дневнику недоступен.": "Šī kopīgotā dienasgrāmata nav pieejama.",
    "Права доступа изменились. Обновите дневник.": "Piekļuves tiesības ir mainījušās. Atjauniniet dienasgrāmatu.",
    "Текущий пароль неверен.": "Pašreizējā parole nav pareiza.",
    "Укажите имя до 64 символов.": "Ievadiet vārdu līdz 64 rakstzīmēm.",
    "Откройте настройки своего дневника.": "Atveriet savas dienasgrāmatas iestatījumus.",
    "Требуется доступ администратора MyWorld.": "Nepieciešama MyWorld administratora piekļuve.",
    "Пароли не совпадают.": "Paroles nesakrīt.",
    "Выберите аккаунт пользователя для смены пароля.": "Izvēlieties lietotāja kontu, kuram vēlaties mainīt paroli.",
    "Управляйте аккаунтом в MyWorld Money.": "Pārvaldiet savu kontu MyWorld Money.",
    "Требуется доступ администратора.": "Nepieciešama administratora piekļuve.",
    "Аккаунт недоступен.": "Šis konts nav pieejams.",
    "Подтвердите удаление аккаунта и его дневника.": "Apstipriniet konta un tā dienasgrāmatas dzēšanu.",
    "Настройка доступна администратору MyWorld.": "Šo iestatījumu var mainīt tikai MyWorld administrators.",
    "Этот дневник уже связан с аккаунтом MyWorld.": "Šī dienasgrāmata jau ir piesaistīta MyWorld kontam.",
    "Старый дневник недоступен.": "Iepriekšējā dienasgrāmata nav pieejama.",
    "В новом дневнике уже есть данные. Привязка доступна только для пустого дневника.": "Jaunajā dienasgrāmatā jau ir dati. Piesaistīt var tikai tukšu dienasgrāmatu.",
    "Старый дневник уже связан с аккаунтом.": "Iepriekšējā dienasgrāmata jau ir piesaistīta kontam.",
    "Общий доступ недоступен.": "Kopīgota piekļuve nav pieejama.",
    "Откройте свой дневник, чтобы управлять доступом.": "Lai pārvaldītu piekļuvi, atveriet savu dienasgrāmatu.",
    "Управляйте аккаунтами в MyWorld Money.": "Pārvaldiet kontus MyWorld Money.",
    "Настройка доступна администратору.": "Šo iestatījumu var mainīt tikai administrators.",
    "Проверьте настройки регистрации.": "Pārbaudiet reģistrācijas iestatījumus.",
    "Некорректная ссылка приглашения.": "Uzaicinājuma saite nav derīga.",
    "Это ссылка на ваш дневник.": "Šī ir saite uz jūsu dienasgrāmatu.",
    "Ссылка отозвана или уже использована.": "Saite ir atsaukta vai jau izmantota.",
    "Укажите понятное название приглашения.": "Norādiet saprotamu uzaicinājuma nosaukumu.",
    "Выберите уровень доступа.": "Izvēlieties piekļuves līmeni.",
    "Приглашение не найдено.": "Uzaicinājums nav atrasts.",
    "Название должно помещаться в одну строку (до 60 символов).": "Ievadiet vienas rindas nosaukumu līdz 60 rakstzīmēm.",
    "Проверьте настройки.": "Pārbaudiet iestatījumus.",
    "Сессия устарела. Обновите страницу.": "Sesijas derīguma termiņš ir beidzies. Atjauniniet lapu.",
    "Файл слишком большой.": "Fails ir pārāk liels.",
    "Некорректная запись.": "Ieraksts nav derīgs.",
    "Аккаунт изменился. Обновите страницу.": "Konts ir mainījies. Atjauniniet lapu.",
    "Это действие доступно владельцу дневника.": "Šī darbība ir pieejama tikai dienasgrāmatas īpašniekam.",
    "Дата и время записи": "Ieraksta datums un laiks",
    "Тип": "Veids",
    "Верхнее": "Sistoliskais",
    "Нижнее": "Diastoliskais",
    "Препарат": "Zāles",
    "Доза": "Deva",
    "Метки": "Atzīmes",
    "Заметка": "Piezīme",
    "Часовой пояс": "Laika josla",
    "Время UTC": "UTC laiks",
    "Измерение": "Mērījums",
    "Приём": "Lietotā deva",
    "Действие недоступно.": "Šī darbība nav pieejama.",
    "Неверный пароль или слишком много попыток. Попробуйте позже.": "Nepareiza parole vai pārāk daudz mēģinājumu. Mēģiniet vēlāk.",
    "Журнал изменился в другом окне. Обновите страницу и повторите.": "Dienasgrāmata ir mainīta citā logā. Atjauniniet lapu un mēģiniet vēlreiz.",
    "Запись не найдена.": "Ieraksts nav atrasts.",
    "Запись уже удалена.": "Ieraksts jau ir dzēsts.",
    "Препарат недоступен. Выберите его из справочника.": "Šīs zāles nav pieejamas. Izvēlieties tās no zāļu saraksta.",
    "Это напоминание уже закрыто.": "Šis atgādinājums jau ir aizvērts.",
    "Это название уже есть в справочнике. Проверьте также архив.": "Šis nosaukums jau ir zāļu sarakstā. Pārbaudiet arī arhīvu.",
    "Выберите JSON-копию дневника давления.": "Izvēlieties asinsspiediena dienasgrāmatas JSON rezerves kopiju.",
    "В копии есть некорректная запись.": "Rezerves kopijā ir nederīgs ieraksts.",
    "В копии есть некорректная метка.": "Rezerves kopijā ir nederīga atzīme.",
    "Некорректный справочник лекарств.": "Zāļu saraksts nav derīgs.",
    "В копии не найден препарат, связанный с приёмом.": "Rezerves kopijā nav atrastas ar devu saistītās zāles.",
    "Войдите в журнал.": "Ieejiet dienasgrāmatā.",
    "Некорректные данные.": "Dati nav derīgi.",
    "Журнал недоступен. Проверьте права на закрытую папку данных.": "Dienasgrāmata nav pieejama. Pārbaudiet privātās datu mapes piekļuves tiesības.",
    "Исходный код · AGPL‑3.0": "Pirmkods · AGPL‑3.0",
    "Выберите дату": "Izvēlieties datumu",
    "Сохранить": "Saglabāt",
    "Все": "Visi",
    "Закрыть": "Aizvērt",
    "Готово": "Gatavs",
    "Выберите вариант": "Izvēlieties iespēju",
    "Ничего не найдено.": "Nekas nav atrasts.",
    "Поиск по списку": "Meklēt sarakstā",
    "Обновление…": "Atjaunina…",
    "Данные обновлены.": "Dati atjaunināti.",
    "Не удалось обновить данные.": "Neizdevās atjaunināt datus.",
    "Потяните вниз, чтобы обновить": "Pavelciet uz leju, lai atjauninātu",
    "Отпустите для обновления": "Atlaidiet, lai atjauninātu",
    "Все записи": "Visi ieraksti",
    "Измерения": "Mērījumi",
    "Лекарства": "Zāles",
    "ч": "st.",
    "Тёмная": "Tumšs",
    "Светлая": "Gaišs",
    "Как в системе": "Kā ierīcē",
    "Лайм": "Laima zaļš",
    "Голубой": "Debeszils",
    "Оранжевый": "Oranžs",
    "Фиолетовый": "Violets",
    "Розовый": "Rozā",
    "Красный": "Sarkans",
    "Бирюзовый": "Tirkīza",
    "Жёлтый": "Dzeltens",
    "Откройте страницу в Safari и нажмите «Поделиться».": "Atveriet šo lapu pārlūkā Safari un pieskarieties «Kopīgot».",
    "Выберите «На экран Домой».": "Izvēlieties «Pievienot sākuma ekrānam».",
    "Включите «Открывать как веб-приложение», если есть такой пункт, и нажмите «Добавить».": "Ja šī iespēja ir pieejama, ieslēdziet atvēršanu kā tīmekļa lietotni un pieskarieties «Pievienot».",
    "Откройте страницу в Chrome и нажмите ⋮.": "Atveriet šo lapu pārlūkā Chrome un pieskarieties ⋮.",
    "Выберите «Установить приложение» или «Добавить на главный экран».": "Izvēlieties «Instalēt lietotni» vai «Pievienot sākuma ekrānam».",
    "Установить приложение": "Instalēt lietotni",
    "Дневник давления на главном экране": "Asinsspiediena dienasgrāmata sākuma ekrānā",
    "Открывайте дневник одним касанием.": "Atveriet asinsspiediena dienasgrāmatu ar vienu pieskārienu.",
    "Установить": "Instalēt",
    "Дневник на главном экране": "Dienasgrāmata sākuma ekrānā",
    "Для чтения и сохранения записей нужно подключение к вашему серверу.": "Lai skatītu un saglabātu ierakstus, nepieciešams savienojums ar serveri.",
    "Запрос не выполнен.": "Pieprasījumu neizdevās izpildīt.",
    "Фильтр по метке": "Filtrēt pēc atzīmes",
    "Пульс не записан": "Pulss nav reģistrēts",
    "уд/мин": "sit./min",
    "мм рт. ст.": "mm Hg",
    "Создать журнал": "Izveidot dienasgrāmatu",
    "Создать аккаунт": "Izveidot kontu",
    "Войти в старый дневник": "Ieiet iepriekšējā dienasgrāmatā",
    "Войти": "Ieiet",
    "Создайте пароль для своего журнала": "Izveidojiet dienasgrāmatas paroli",
    "Вход с аккаунтом MyWorld": "Ieiešana ar MyWorld kontu",
    "Давление, пульс и лекарства": "Asinsspiediens, pulss un zāles",
    "Войдите в свой аккаунт, чтобы принять приглашение.": "Ieejiet savā kontā, lai pieņemtu uzaicinājumu.",
    "Новый пароль": "Jaunā parole",
    "Пароль": "Parole",
    "Оставаться в системе на этом устройстве 30 дней": "Atcerēties pierakstīšanos šajā ierīcē 30 dienas",
    "Вернуться ко входу": "Atgriezties pie pierakstīšanās",
    "Войти с аккаунтом MyWorld": "Ieiet ar MyWorld kontu",
    "Предыдущая неделя": "Iepriekšējā nedēļa",
    "Неделя с": "Nedēļa no",
    "Эта неделя": "Šī nedēļa",
    "Следующая неделя": "Nākamā nedēļa",
    "· записей": "· Ieraksti",
    "Сегодня": "Šodien",
    "Записи за день": "Dienas ieraksti",
    "Настройки": "Iestatījumi",
    "Последнее измерение": "Jaunākais mērījums",
    "мм рт. ст. ·": "mm Hg ·",
    "Добавьте первое измерение": "Pievienojiet pirmo mērījumu",
    "Пульс ·": "Pulss ·",
    "Последний приём ·": "Pēdējā lietotā deva ·",
    "Приём лекарства": "Zāļu lietošana",
    "Последние записи": "Jaunākie ieraksti",
    "Записей пока нет.": "Ierakstu vēl nav.",
    "Подходящих записей нет.": "Nav atbilstošu ierakstu.",
    "История": "Vēsture",
    "Измерения и приёмы": "Mērījumi un zāļu devas",
    "Поиск": "Meklēt",
    "Препарат, метка или заметка": "Zāles, atzīme vai piezīme",
    "Метка": "Atzīme",
    "Все метки": "Visas atzīmes",
    "Показать все даты": "Rādīt visus datumus",
    "мм рт. ст. · ориентир верхнего": "mm Hg · sistoliskā spiediena orientieris",
    "Среднее за период ·": "Vidēji periodā ·",
    "замер": "mērījums",
    "замера": "mērījumi",
    "замеров": "mērījumi",
    "График давления и приёмов": "Asinsspiediens un zāļu devas",
    "Нажмите на точку, чтобы открыть запись. Кольцом отмечены записи с заметкой.": "Pieskarieties punktam, lai atvērtu ierakstu. Ierakstus ar piezīmēm iezīmē aplis.",
    "При большом числе записей график показывает выборку.": "Ja ierakstu ir daudz, diagrammā redzama to izlase.",
    "За период записей пока нет.": "Šajā periodā ierakstu nav.",
    "· Пульс": "· Pulss",
    "Среднее ·": "Vidēji ·",
    "График пульса": "Pulsa diagramma",
    "На графике показана выборка записей.": "Diagrammā redzama ierakstu izlase.",
    "За период пульс не записывали.": "Šajā periodā pulsa mērījumu nav.",
    "утро": "rīts",
    "вечер": "vakars",
    "Утро": "Rīts",
    "Вечер": "Vakars",
    "Какие замеры входят в график?": "Kuri mērījumi ir iekļauti?",
    "Утренние — с 04:00 до 11:59, вечерние — с 16:00 до 23:59 по времени записи. Метки «утро» и «вечер» позволяют указать группу вручную.": "Rīta mērījumi aptver laiku no 04.00 līdz 11.59, vakara mērījumi no 16.00 līdz 23.59 pēc ieraksta laika. Lai grupu norādītu manuāli, izmantojiet atzīmi «rīts» vai «vakars».",
    "Утренних и вечерних замеров за период пока нет.": "Šajā periodā nav rīta vai vakara mērījumu.",
    "Нет замеров": "Nav mērījumu",
    "Предыдущий день с замерами": "Iepriekšējā diena ar mērījumiem",
    "Следующий день с замерами": "Nākamā diena ar mērījumiem",
    "Средние значения за выбранный период": "Vidējās vērtības atlasītajā periodā",
    "Сравнение утренних и вечерних замеров": "Rīta un vakara mērījumi",
    "Каждая точка показывает среднее за утро или вечер одного дня. Нажмите на точку, чтобы посмотреть этот день.": "Katrs punkts rāda vienas dienas rīta vai vakara vidējo vērtību. Pieskarieties punktam, lai skatītu attiecīgo dienu.",
    "другие замеры": "citi mērījumi",
    "приёмы": "zāļu devas",
    "из": "no",
    "Дни выбранного периода": "Atlasītā perioda dienas",
    "Пн": "P",
    "Вт": "O",
    "Ср": "T",
    "Чт": "C",
    "Пт": "Pk",
    "Сб": "S",
    "Вс": "Sv",
    "Другой замер": "Cits mērījums",
    "Записаны в то же время": "Reģistrēti vienā laikā",
    "Другие приёмы рядом с замерами": "Citas devas tuvu mērījumu laikam",
    "мин": "min",
    "Нет замера за": "Nav mērījuma",
    "Замер в минуту приёма ·": "Mērījums vienā minūtē ar devu ·",
    ". Порядок записей неясен.": ". Ierakstu secība nav skaidra.",
    "Пар для графика ·": "Mērījumu pāri ·",
    "Без замера после": "Nav mērījuma pēc devas",
    "Без замера до": "Nav mērījuma pirms devas",
    "Замер в минуту приёма": "Mērījums vienā minūtē ar devu",
    "Другой приём между замерами": "Cita deva starp mērījumiem",
    "Давление до и после приёма": "Asinsspiediens pirms un pēc devas",
    "До приёма": "Pirms devas",
    "После приёма": "Pēc devas",
    "Линия соединяет два замера одного приёма. Точное время видно в списке ниже.": "Līnija savieno divus vienas devas mērījumus. Precīzi laiki redzami zemāk esošajā sarakstā.",
    "На графике показаны 60 пар из": "Diagrammā redzami 60 pāri no",
    "мин · верхнее": "min · sistoliskais",
    "· нижнее": "· diastoliskais",
    "Медиана · верхнее": "Mediāna · sistoliskais",
    "Медиана · нижнее": "Mediāna · diastoliskais",
    "Изменение давления относительно замера до приёма": "Asinsspiediena izmaiņas, salīdzinot ar mērījumu pirms devas",
    "По горизонтали — минуты после приёма, по вертикали — разница с замером до приёма.": "Horizontālā ass rāda minūtes pēc devas. Vertikālā ass rāda atšķirību no mērījuma pirms devas.",
    "0 мин": "0 min",
    "мин после приёма": "min pēc devas",
    "На графике показана равномерная выборка точек. Медиана рассчитана по всем подходящим парам.": "Diagrammā redzama vienmērīga punktu izlase. Mediāna aprēķināta no visiem atbilstošajiem pāriem.",
    "До и после": "Pirms un pēc",
    "Разница": "Atšķirība",
    "Выберите препарат и дозу, чтобы увидеть график.": "Izvēlieties zāles un devu, lai skatītu diagrammu.",
    "Для графика нужна пара замеров до и после без другого записанного приёма между ними.": "Diagrammai nepieciešams mērījums pirms un pēc devas, starp kuriem nav reģistrēta cita deva.",
    "Посмотреть замеры по приёмам": "Skatīt mērījumus pēc devas",
    "Все препараты": "Visas zāles",
    "Все дозы": "Visas devas",
    "Окно сравнения": "Salīdzināšanas intervāls",
    "За период приёмы лекарств не записывали.": "Šajā periodā nav reģistrētu devu.",
    "График показывает изменения между замерами. По ним нельзя определить, чем вызвано изменение.": "Diagramma rāda izmaiņas starp mērījumiem. Tā neļauj noteikt izmaiņu cēloni.",
    "Статистика": "Statistika",
    "Измерения и фактические приёмы": "Mērījumi un lietotās devas",
    "Настроить статистику": "Pielāgot statistiku",
    "Все блоки статистики скрыты.": "Visas statistikas kartītes ir paslēptas.",
    "Период статистики": "Statistikas periods",
    "Обычная доза ·": "Parastā deva ·",
    "Доза задаётся при записи": "Devu norāda ierakstā",
    "Справочник препаратов": "Zāļu saraksts",
    "План приёма лекарств": "Zāļu lietošanas plāns",
    "Лекарства сегодня": "Zāles šodien",
    "{done} из {total} отмечено": "Atzīmēts: {done} no {total}",
    "День": "Diena",
    "Не отмечено": "Nav atzīmēts",
    "Отметить приём": "Atzīmēt lietošanu",
    "Отменить отметку": "Atcelt atzīmi",
    "Приём отмечен": "Lietošana atzīmēta",
    "Отметка отменена": "Atzīme atcelta",
    "Время дня": "Dienas laiks",
    "Если приёмов одного препарата несколько, ручная запись засчитывается по времени: утро — до 12:00, день — до 17:00, затем вечер.": "Ja vienas zāles paredzētas vairākas reizes dienā, manuālos ierakstus pieskaita pēc laika: rīts līdz 12.00, diena līdz 17.00, pēc tam vakars.",
    "Добавить приём в план": "Pievienot devu plānam",
    "Включить план": "Ieslēgt plānu",
    "Приостановить план": "Apturēt plānu",
    "План включён": "Plāns ir ieslēgts",
    "План выключен": "Plāns ir izslēgts",
    "За последние 7 дней": "Pēdējās 7 dienas",
    "Удалить приём из плана?": "Izņemt devu no plāna?",
    "Удалить из плана": "Izņemt no plāna",
    "Укажите препарат, время дня и дозу.": "Norādiet zāles, dienas laiku un devu.",
    "Проверьте план приёма лекарств.": "Pārbaudiet zāļu lietošanas plānu.",
    "Этот приём уже есть в плане.": "Šī deva jau ir plānā.",
    "Приём не найден в плане.": "Deva plānā nav atrasta.",
    "Обновите план на сегодня и повторите.": "Atjauniniet šodienas plānu un mēģiniet vēlreiz.",
    "План приёма заполнен.": "Zāļu lietošanas plāns ir pilns.",
    "Добавьте приём в план.": "Pievienojiet devu plānam.",
    "В плане пока нет приёмов.": "Plānā vēl nav devu.",
    "Доза по плану": "Plānotā deva",
    "Добавить препарат": "Pievienot zāles",
    "Записать приём:": "Reģistrēt devu",
    "Добавьте препарат, чтобы записывать приём из списка.": "Pievienojiet zāles, lai sarakstā varētu reģistrēt devu.",
    "Справочник пока пуст.": "Saraksts ir tukšs.",
    "Архив": "Arhīvs",
    "Редактировать препарат": "Rediģēt zāles",
    "Название препарата": "Zāļu nosaukums",
    "Обычная доза (по желанию)": "Parastā deva (pēc izvēles)",
    "Например, 5 мг": "Piemēram, 5 mg",
    "Комментарий к препарату": "Piezīmes par zālēm",
    "Укажите свою обычную дозу только если хотите подставлять её в форму. При каждом приёме её можно исправить.": "Norādiet parasto devu, ja vēlaties to automātiski aizpildīt veidlapā. Devu var mainīt katrā ierakstā.",
    "Выберите препарат": "Izvēlieties zāles",
    "Приёмов за": "Devas",
    "дн. ·": "dienās ·",
    "Записать приём": "Reģistrēt devu",
    "Редактировать": "Rediģēt",
    "Вернуть в список": "Atjaunot sarakstā",
    "В архив": "Pārvietot uz arhīvu",
    "Просмотр и редактирование записей": "Skatīt un rediģēt ierakstus",
    "Только просмотр": "Tikai skatīšana",
    "Имя": "Vārds",
    "Логин": "Lietotājvārds",
    "В настройки": "Atpakaļ uz iestatījumiem",
    "Аккаунты": "Konti",
    "Отдельные дневники для каждого": "Katram lietotājam sava dienasgrāmata",
    "Ваш дневник станет аккаунтом администратора. Для входа будет использоваться новый логин и ваш прежний пароль.": "Jūsu dienasgrāmata kļūs par administratora kontu. Lai ieietu, izmantojiet jaunu lietotājvārdu un esošo paroli.",
    "Включить аккаунты": "Ieslēgt kontus",
    "Аккаунт": "Konts",
    "Пароль аккаунта используется в MyWorld Money и в дневнике давления.": "Konta parole darbojas gan MyWorld Money, gan asinsspiediena dienasgrāmatā.",
    "Новые пользователи могут создать свой дневник.": "Jauni lietotāji var izveidot savu dienasgrāmatu.",
    "Регистрация закрыта. Существующие аккаунты по-прежнему доступны.": "Reģistrācija ir slēgta. Esošie lietotāji joprojām var ieiet savā kontā.",
    "· Администратор": "· Administrators",
    "· Ожидает удаления": "· Gaida dzēšanu",
    "Управление регистрацией": "Pārvaldīt reģistrāciju",
    "Аккаунты MyWorld": "MyWorld konti",
    "Открытая регистрация": "Atvērta reģistrācija",
    "Зарегистрировано аккаунтов ·": "Reģistrētie konti ·",
    "Изменить доступ": "Mainīt piekļuvi",
    "Пользователи": "Lietotāji",
    "Текущий пароль": "Pašreizējā parole",
    "Повторите новый пароль": "Atkārtojiet jauno paroli",
    "Открыть регистрацию новых пользователей": "Atļaut jaunu lietotāju reģistrāciju",
    "У каждого пользователя будет свой дневник. Для доступа к вашему нужно отдельное приглашение.": "Katram lietotājam ir privāta dienasgrāmata. Piekļuvei jūsu dienasgrāmatai nepieciešams atsevišķs uzaicinājums.",
    "Включить": "Ieslēgt",
    "Общий доступ": "Kopīgošana",
    "Доступен с аккаунтом MyWorld": "Pieejama ar MyWorld kontu",
    "Сначала включите аккаунты": "Vispirms ieslēdziet kontus",
    "Открыть настройки аккаунтов": "Atvērt konta iestatījumus",
    "Приглашения и доступные дневники": "Uzaicinājumi un kopīgotās dienasgrāmatas",
    "Мой дневник": "Mana dienasgrāmata",
    "Пригласить": "Uzaicināt",
    "Ожидает принятия": "Gaida apstiprinājumu",
    "Вы пока никому не открывали доступ.": "Jūs vēl neesat kopīgojis savu dienasgrāmatu.",
    "Поделились со мной": "Kopīgots ar mani",
    "Общих дневников пока нет.": "Kopīgotu dienasgrāmatu vēl nav.",
    "Ссылка-приглашение": "Uzaicinājuma saite",
    "Отправьте ссылку нужному человеку. После принятия она привязывается к его аккаунту.": "Nosūtiet saiti personai, kuru vēlaties uzaicināt. Pēc pieņemšanas saite tiks piesaistīta šīs personas kontam.",
    "Ссылка": "Saite",
    "Копировать ссылку": "Kopēt saiti",
    "Ссылка скопирована": "Saite nokopēta",
    "Принять приглашение?": "Pieņemt uzaicinājumu?",
    "Общий дневник появится в разделе «Общий доступ» вашего аккаунта.": "Dienasgrāmata būs redzama sadaļā «Kopīgošana» jūsu kontā.",
    "Принять": "Pieņemt",
    "Профиль": "Profils",
    "Напоминания о замерах": "Mērījumu atgādinājumi",
    "Утро и вечер ·": "Rīts un vakars ·",
    "По времени и после приёма": "Noteiktā laikā un pēc devas",
    "будильник уведомления звук push повторный замер после таблетки": "modinātājs paziņojumi skaņa atkārtots mērījums pēc zāļu devas",
    "Интервал до и после приёма": "Intervāls pirms un pēc devas",
    "Выбрать видимые графики и блоки": "Izvēlieties rādāmās diagrammas un kartītes",
    "Как измерять дома": "Mērīšana mājās",
    "Памятка по домашним измерениям": "Norādījumi mērīšanai mājās",
    "Приложение": "Lietotne",
    "Внешний вид": "Izskats",
    "Размер текста": "Teksta lielums",
    "Экспорт PDF": "Eksportēt PDF",
    "Отчёт за выбранный период для печати": "Drukājama atskaite par izvēlēto periodu",
    "Отчёт дневника давления": "Asinsspiediena dienasgrāmatas atskaite",
    "Открыть отчёт": "Atvērt atskaiti",
    "Начало периода": "Sākuma datums",
    "Конец периода": "Beigu datums",
    "Оставьте даты пустыми, чтобы включить все записи.": "Atstājiet abus datumus tukšus, lai iekļautu visus ierakstus.",
    "Распечатать / сохранить PDF": "Drukāt / saglabāt PDF",
    "Весь период": "Viss periods",
    "За этот период записей нет.": "Šajā periodā nav ierakstu.",
    "Метки и заметка": "Tagi un piezīmes",
    "Приёмы лекарств": "Zāļu lietošana",
    "Проверьте даты отчёта.": "Pārbaudiet atskaites datumus.",
    "Период с :date": "No :date",
    "Период по :date": "Līdz :date",
    "Обычный размер": "Standarta",
    "Крупный текст": "Liels",
    "Название, тема и цвет акцента": "Nosaukums, tēma un akcenta krāsa",
    "Добавить ярлык на главный экран": "Pievienot saīsni sākuma ekrānam",
    "Аккаунт и доступ": "Konts un piekļuve",
    "Пользователи MyWorld и смена паролей": "MyWorld lietotāji un paroļu maiņa",
    "Регистрация и управление аккаунтами": "Reģistrācija un kontu pārvaldība",
    "Аккаунт MyWorld": "MyWorld konts",
    "Войти с логином от кошелька": "Ieiet ar MyWorld Money kontu",
    "Привязать старый дневник": "Piesaistīt iepriekšējo dienasgrāmatu",
    "Открывать прежние записи из аккаунта MyWorld": "Atvērt iepriekšējos ierakstus ar MyWorld kontu",
    "Приглашения и общие дневники": "Uzaicinājumi un kopīgotās dienasgrāmatas",
    "Данные": "Dati",
    "Экспорт и резервные копии": "Eksports un rezerves kopijas",
    "CSV, копия JSON и восстановление": "CSV, JSON kopija un atjaunošana",
    "бэкап": "rezerves kopija",
    "Дневники": "Dienasgrāmatas",
    "Вернуться к своим записям": "Atgriezties pie saviem ierakstiem",
    "Общие дневники": "Kopīgotās dienasgrāmatas",
    "Дневники, к которым есть доступ": "Dienasgrāmatas, kas kopīgotas ar jums",
    "Доступ": "Piekļuve",
    "Отказаться от доступа": "Atteikties no piekļuves",
    "Убрать этот дневник из списка общих": "Noņemt šo dienasgrāmatu no kopīgoto saraksta",
    "По запросу ничего не найдено.": "Nav atbilstošu iestatījumu.",
    "Логин ·": "Lietotājvārds ·",
    "Изменить имя": "Mainīt vārdu",
    "Изменить пароль": "Mainīt paroli",
    "Автовход": "Atcerēties pierakstīšanos",
    "Включён на этом устройстве": "Ieslēgts šajā ierīcē",
    "Выключен на этом устройстве": "Izslēgts šajā ierīcē",
    "запомнить вход пароль": "atcerēties pierakstīšanos parole",
    "Выйти": "Iziet",
    "Поиск по настройкам": "Meklēt iestatījumos",
    "На главную": "Atpakaļ uz sākumu",
    "Утренний замер": "Rīta mērījums",
    "Вечерний замер": "Vakara mērījums",
    "Браузер не разрешил воспроизвести звук.": "Pārlūks neļāva atskaņot skaņu.",
    "Уведомления на этом устройстве": "Paziņojumi šajā ierīcē",
    "На iPhone или iPad добавьте дневник на экран «Домой» и откройте его по ярлыку.": "iPhone vai iPad ierīcē pievienojiet dienasgrāmatu sākuma ekrānam un atveriet to no saīsnes.",
    "Для push требуется HTTPS и браузер с поддержкой уведомлений.": "Pašpiegādes paziņojumiem nepieciešams HTTPS un pārlūks ar paziņojumu atbalstu.",
    "Подготовка push не удалась.": "Neizdevās sagatavot pašpiegādes paziņojumus.",
    "Проверяем настройки…": "Pārbauda iestatījumus…",
    "Для отправки push на сервере нужны PHP cURL и OpenSSL.": "Pašpiegādes paziņojumiem serverī nepieciešams PHP cURL un OpenSSL.",
    "Отключить push": "Izslēgt pašpiegādes paziņojumus",
    "Включить push": "Ieslēgt pašpiegādes paziņojumus",
    "Тест push": "Pārbaudīt pašpiegādes paziņojumus",
    "Серверный планировщик работает.": "Servera plānotājs darbojas.",
    "Для push при закрытом дневнике запускайте cron раз в минуту.": "Lai saņemtu paziņojumus, kad dienasgrāmata ir aizvērta, palaidiet cron uzdevumu reizi minūtē.",
    "Cron через HTTPS": "Cron ar HTTPS",
    "Только администратор может настроить cron.": "Cron var iestatīt tikai administrators.",
    "Создать ключ и команду": "Izveidot atslēgu un komandu",
    "Новый ключ заменит предыдущий. Скопируйте команду сразу после создания.": "Jaunā atslēga aizstās iepriekšējo. Nokopējiet komandu uzreiz pēc izveides.",
    "Команда для планировщика": "Plānotāja komanda",
    "Копировать команду": "Kopēt komandu",
    "Команда скопирована": "Komanda nokopēta",
    "Вставьте команду в планировщик и выберите запуск каждую минуту.": "Ielīmējiet komandu plānotājā un iestatiet palaišanu reizi minūtē.",
    "Выключить звук в дневнике": "Izslēgt skaņu dienasgrāmatā",
    "Включить звук в дневнике": "Ieslēgt skaņu dienasgrāmatā",
    "Звук в открытом дневнике можно включить здесь. Звук системных уведомлений задаётся в настройках устройства.": "Šeit var regulēt skaņu, kamēr dienasgrāmata ir atvērta. Sistēmas paziņojumu skaņu iestata ierīcē.",
    "Разрешите уведомления в настройках браузера или телефона.": "Atļaujiet paziņojumus pārlūka vai tālruņa iestatījumos.",
    "Тест отправлен в службу уведомлений.": "Pārbaudes paziņojums nosūtīts paziņojumu pakalpojumam.",
    "Время утреннего замера": "Rīta mērījuma laiks",
    "Время вечернего замера": "Vakara mērījuma laiks",
    "Напомнить через, в минутах": "Atgādināt pēc tik minūtēm",
    "Повторный замер после приёма": "Atkārtots mērījums pēc devas",
    "Ежедневные замеры": "Ikdienas mērījumi",
    "По местному времени устройства.": "Tiek izmantots ierīces vietējais laiks.",
    "Напомнить через": "Atgādināt pēc",
    "Укажите интервал, согласованный с врачом. Настройка применяется к новым записям о приёмах.": "Norādiet ar ārstu saskaņoto intervālu. Iestatījums attiecas uz jauniem devu ierakstiem.",
    "· приём в": "· deva plkst.",
    "· замер через": "· mērījums pēc",
    "Запланировано на": "Ieplānots uz",
    "Записать замер": "Reģistrēt mērījumu",
    "Экспорт и резервное копирование": "Eksports un rezerves kopijas",
    "Экспорт CSV": "Eksportēt CSV",
    "Все записи для просмотра и передачи врачу": "Visi ieraksti pārskatīšanai vai nosūtīšanai ārstam",
    "Скачать резервную копию": "Lejupielādēt rezerves kopiju",
    "JSON с записями, справочником и настройками": "JSON ar ierakstiem, zālēm un iestatījumiem",
    "Восстановить из JSON": "Atjaunot no JSON",
    "Заменить текущий журнал резервной копией": "Aizstāt pašreizējo dienasgrāmatu ar rezerves kopiju",
    "Название": "Nosaukums",
    "Тема": "Tēma",
    "Цвет акцента": "Akcenta krāsa",
    "Этот интервал определяет, какие уже записанные измерения попадут в сравнение.": "Šis intervāls nosaka, kuri iepriekšējie mērījumi tiks iekļauti salīdzinājumā.",
    "Перед замером спокойно посидите 5 минут. Если врач не дал другую схему, запишите два показания с интервалом примерно в минуту.": "Pirms mērīšanas mierīgi pasēdiet 5 minūtes. Ja ārsts nav norādījis citādi, reģistrējiet divus mērījumus ar apmēram minūtes intervālu.",
    "Памятка по домашнему измерению": "Norādījumi mērīšanai mājās",
    "Измерение давления": "Asinsspiediena mērījums",
    "Фактический приём ·": "Lietotā deva ·",
    "Удалить": "Dzēst",
    "Убрать метку": "Noņemt atzīmi",
    "Можно добавить до десяти меток.": "Var pievienot līdz desmit atzīmēm.",
    "Метки получились слишком длинными.": "Atzīmes ir pārāk garas.",
    "Например, утро, после прогулки": "Piemēram, rīts, pēc pastaigas",
    "Ранее использованные метки": "Iepriekš lietotās atzīmes",
    "Выбранные метки": "Atlasītās atzīmes",
    "Заметка к этому приёму": "Piezīme par šo devu",
    "Например, после пробуждения": "Piemēram, pēc pamošanās",
    "Фактически принятая доза": "Lietotā deva",
    "Верхнее · мм рт. ст.": "Sistoliskais · mm Hg",
    "Нижнее · мм рт. ст.": "Diastoliskais · mm Hg",
    "Пульс · уд/мин (по желанию)": "Pulss · sit./min (pēc izvēles)",
    "Изменить приём": "Rediģēt devu",
    "Изменить измерение": "Rediģēt mērījumu",
    "Новое измерение": "Jauns mērījums",
    "Дата": "Datums",
    "Время": "Laiks",
    "Часовой пояс устройства ·": "Ierīces laika josla ·",
    "Подтвердить приём": "Apstiprināt devu",
    "Дневник ·": "Dienasgrāmata ·",
    "Главная": "Sākums",
    "Добавить": "Pievienot",
    "После привязки старые записи откроются в этом аккаунте MyWorld. Укажите пароль прежнего дневника.": "Pēc piesaistīšanas iepriekšējie ieraksti būs pieejami šajā MyWorld kontā. Ievadiet vecās dienasgrāmatas paroli.",
    "Пароль старого дневника": "Iepriekšējās dienasgrāmatas parole",
    "Привязать": "Piesaistīt dienasgrāmatu",
    "Регистрация": "Reģistrācija",
    "Разрешить создавать аккаунты": "Atļaut izveidot kontus",
    "Ваше имя": "Jūsu vārds",
    "Новый пароль действует в обоих приложениях MyWorld.": "Jaunā parole darbojas abās MyWorld lietotnēs.",
    "Выход из дневника удаляет сохранённый вход на этом устройстве.": "Izejot tiks dzēsta saglabātā pierakstīšanās šajā ierīcē.",
    "Задать новый пароль": "Iestatīt jaunu paroli",
    "Удалить аккаунт": "Dzēst kontu",
    "Новый пароль будет действовать в обоих приложениях. Пользователю потребуется войти заново.": "Jaunā parole darbojas abās lietotnēs. Lietotājam būs jāpierakstās vēlreiz.",
    "Новый пароль ·": "Jaunā parole ·",
    "Пароль администратора": "Administratora parole",
    "Сменить пароль": "Mainīt paroli",
    "Удалить аккаунт ·": "Dzēst kontu ·",
    "Удалить аккаунт и его дневник навсегда": "Neatgriezeniski dzēst kontu un tā dienasgrāmatu",
    "Поделиться дневником": "Kopīgot dienasgrāmatu",
    "Для кого": "Kam paredzēts?",
    "Например, для семьи": "Piemēram, ģimenei",
    "Разрешить редактировать записи": "Atļaut rediģēt ierakstus",
    "По умолчанию доступ только для просмотра.": "Pēc noklusējuma ierakstus var tikai skatīt.",
    "Создать ссылку": "Izveidot saiti",
    "Доступ ·": "Piekļuve ·",
    "Отозвать доступ": "Atsaukt piekļuvi",
    "Отозвать доступ?": "Atsaukt piekļuvi?",
    "Приглашение и доступ к дневнику будут отозваны.": "Uzaicinājums un piekļuve dienasgrāmatai tiks atsaukti.",
    "Отозвать": "Atsaukt",
    "Отказаться от доступа?": "Atteikties no piekļuves dienasgrāmatai?",
    "Дневник исчезнет из списка общих.": "Dienasgrāmata vairs nebūs redzama kopīgoto sarakstā.",
    "Отказаться": "Atteikties",
    "Приёмы в одно время": "Vienlaicīgi lietotās devas",
    "Добавить запись": "Pievienot ierakstu",
    "Давление и пульс": "Asinsspiediens un pulss",
    "Препарат и доза": "Zāles un deva",
    "Вернуть препарат": "Atjaunot zāles sarakstā",
    "Убрать в архив": "Pārvietot uz arhīvu",
    "История приёмов сохранится.": "Iepriekš lietotās devas paliks dienasgrāmatā.",
    "Удалить запись?": "Dzēst ierakstu?",
    "Запись будет удалена из журнала и статистики.": "Ieraksts tiks dzēsts no dienasgrāmatas un statistikas.",
    "Восстановить журнал": "Atjaunot dienasgrāmatu",
    "Резервная копия": "Rezerves kopija",
    "Заменить текущие записи данными из этой копии": "Aizstāt pašreizējos ierakstus ar datiem no šīs kopijas",
    "Восстановить": "Atjaunot",
    "Выйти из журнала?": "Iziet no dienasgrāmatas?",
    "При следующем входе понадобится пароль.": "Lai ieietu vēlreiz, būs nepieciešama parole.",
    "Ещё замер": "Vēl viens mērījums",
    "Часовой пояс устройства изменился. Откройте форму заново.": "Ierīces laika josla ir mainījusies. Atveriet veidlapu vēlreiz.",
    "Такого местного времени нет. Проверьте дату и время.": "Šāds vietējais laiks nepastāv. Pārbaudiet datumu un laiku.",
    "Подтвердите замену журнала.": "Apstipriniet dienasgrāmatas aizstāšanu.",
    "Выберите JSON-файл до 10 МБ.": "Izvēlieties JSON failu līdz 10 MB.",
    "Файл содержит некорректный JSON.": "Failā ir nederīgi JSON dati.",
    "Пароль обновлён": "Parole nomainīta",
    "Имя сохранено": "Vārds saglabāts",
    "Аккаунт удалён": "Konts dzēsts",
    "Настройка автовхода сохранена": "Pierakstīšanās atcerēšanās iestatījums saglabāts",
    "Старый дневник привязан": "Iepriekšējā dienasgrāmata piesaistīta",
    "Замер запланирован ·": "Mērījums ieplānots ·",
    "Сохранено": "Saglabāts",
    "Запись удалена": "Ieraksts dzēsts",
    "Журнал восстановлен": "Dienasgrāmata atjaunota",
    "Обновляю приложение…": "Atjaunina lietotni…",
    "Язык": "Valoda",
    "Версия приложения": "Lietotnes versija",
    "Загрузка…": "Ielādē…",
    "Основная навигация": "Galvenā navigācija",
    "Напоминание о замере": "Mērījuma atgādinājums",
    "Push-служба не приняла уведомление (HTTP {status}).": "Pašpiegādes pakalpojums noraidīja paziņojumu (HTTP {status}).",
    "Push-служба не приняла уведомление (HTTP {status}, причина: {reason}).": "Pašpiegādes pakalpojums noraidīja paziņojumu (HTTP {status}, iemesls: {reason})."
  }
}
TRANSLATIONS
    ,true,512,JSON_THROW_ON_ERROR);
    return $dictionary[$lang];
}

function pressureText(string $source, array $parameters=[]): string
{
    $localized=pressureTranslations()[$source]??$source;
    return $parameters?strtr($localized,$parameters):$localized;
}

function pressureHtml(string $source): string
{
    return htmlspecialchars(pressureText($source),ENT_QUOTES,'UTF-8');
}

function printPressureReport(array $entries, string $from, string $to): void
{
    $escape = static fn(string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $valid = static function (string $value): bool {
        if ($value === '') return true;
        if (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $value, $parts)) return false;
        return checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1]);
    };
    reject(!$valid($from) || !$valid($to) || ($from !== '' && $to !== '' && $from > $to), 'Проверьте даты отчёта.');
    $formatDate = static fn(string $value): string => substr($value, 8, 2).'.'.substr($value, 5, 2).'.'.substr($value, 0, 4);
    $period = match (true) {
        $from !== '' && $to !== '' => $formatDate($from).' - '.$formatDate($to),
        $from !== '' => pressureText('Период с :date', [':date'=>$formatDate($from)]),
        $to !== '' => pressureText('Период по :date', [':date'=>$formatDate($to)]),
        default => pressureText('Весь период'),
    };
    $entries = array_filter($entries, static function (array $entry) use ($from, $to): bool {
        $day = substr($entry['at'], 0, 10);
        return ($from === '' || $day >= $from) && ($to === '' || $day <= $to);
    });
    uasort($entries, static fn(array $a, array $b): int => $a['timestamp'] <=> $b['timestamp']);
    $tables = [
        ['reading', 'Измерения', ['Верхнее','Нижнее','Пульс'], ['systolic','diastolic','pulse']],
        ['dose', 'Приёмы лекарств', ['Препарат','Доза'], ['name','dose']],
    ];
    header('Content-Type: text/html; charset=UTF-8');
    ?>
<!doctype html>
<html lang="<?= pressureLanguage() ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= pressureHtml('Отчёт дневника давления') ?></title>
<style>
@page { size: A4; margin: 14mm 13mm 16mm; }
*, *::before, *::after { box-sizing: border-box; }
body { margin: 0; color: #172331; background: #eaf0f3; font: 15px/1.45 system-ui, sans-serif; }
.tools, main { width: min(100% - 24px, 210mm); margin-inline: auto; }
.tools { padding-block: 16px 10px; }
.tools button { padding: .7em 1em; border: 0; border-radius: 8px; background: #193e53; color: white; font: inherit; cursor: pointer; }
main { margin-bottom: 20px; padding: 22px clamp(12px, 4vw, 36px) 36px; background: white; }
h1 { margin: 0 0 4px; font-size: 1.65em; line-height: 1.2; }
.period { margin: 0 0 20px; padding-bottom: 12px; border-bottom: 1.5px solid #536c7c; color: #3a5261; }
h2 { font-size: 1.14em; margin: 22px 0 8px; break-after: avoid; }
table { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: .88em; }
thead { display: table-header-group; }
th, td { padding: 7px 5px; border-bottom: 1px solid #c7d2d9; text-align: start; vertical-align: top; overflow-wrap: anywhere; }
th { border-bottom-color: #536c7c; }
th:first-child { width: 22%; }
.reading th:nth-child(n+2):nth-child(-n+4) { width: 12%; }
.dose th:nth-child(2) { width: 26%; }
.dose th:nth-child(3) { width: 16%; }
time { white-space: normal; font-variant-numeric: tabular-nums; }
.notes { white-space: pre-wrap; }
.tags { color: #3a5261; }
tr { break-inside: avoid; }
@media print {
  body { background: white; font-size: 10.5pt; }
  .tools { display: none; }
  main { width: auto; margin: 0; padding: 0; }
}
</style>
</head>
<body>
<div class="tools"><button id="print" type="button"><?= pressureHtml('Распечатать / сохранить PDF') ?></button></div>
<main>
<h1><?= pressureHtml('Отчёт дневника давления') ?></h1>
<p class="period"><?= $escape($period) ?></p>
<?php if (!$entries): ?>
    <p><?= pressureHtml('За этот период записей нет.') ?></p>
<?php endif; ?>
<?php foreach ($tables as [$type,$heading,$columns,$keys]): ?>
    <?php $rows = array_filter($entries, static fn(array $row): bool => $row['type'] === $type); ?>
    <?php if (!$rows) continue; ?>
    <section>
      <h2><?= pressureHtml($heading) ?> <small>(<?= count($rows) ?>)</small></h2>
      <table class="<?= $type ?>">
        <thead><tr><th scope="col"><?= pressureHtml('Дата и время записи') ?></th>
          <?php foreach ($columns as $label): ?><th scope="col"><?= pressureHtml($label) ?></th><?php endforeach; ?>
          <th scope="col"><?= pressureHtml('Метки и заметка') ?></th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
          <tr><td><time datetime="<?= $escape($row['at']) ?>"><?= $escape($formatDate($row['at']).' '.substr($row['at'], 11, 5)) ?></time></td>
          <?php foreach ($keys as $key): ?><td><?= $escape((string)($row[$key] ?? '')) ?></td><?php endforeach; ?>
          <td><?php if (!empty($row['tags'])): ?><div class="tags"><?= $escape(implode(', ', $row['tags'])) ?></div><?php endif; ?><div class="notes"><?= $escape($row['note'] ?? '') ?></div></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </section>
<?php endforeach; ?>
</main>
<script>document.getElementById('print').addEventListener('click', () => window.print());</script>
</body>
</html>
    <?php
    exit;
}

if (PHP_SAPI === 'cli') {
    if (($argv[1] ?? '') !== '--send-reminders') {
        fwrite(STDERR, "Usage: php pressure.php --send-reminders\n");
        exit(1);
    }
    $_SERVER['DOCUMENT_ROOT'] = getenv('PRESSURE_WEB_ROOT') ?: __DIR__;
    try { dispatchAllPressurePush(); }
    catch (Throwable $error) {
        fwrite(STDERR, 'Pressure push: '.$error->getMessage().PHP_EOL);
        exit(1);
    }
    exit;
}
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
header('Content-Language: '.pressureLanguage());
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; worker-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");

$secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
$local = PHP_SAPI === 'cli-server' && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true)
    && preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(?::[0-9]+)?$/D', $_SERVER['HTTP_HOST'] ?? '');
if (!$secure && !$local) {
    http_response_code(403);
    exit(pressureText('Для журнала давления требуется HTTPS.'));
}
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (!is_string($path) || !preg_match('~^/(?!/)[A-Za-z0-9._/%-]*$~D', $path)
    || (PHP_SAPI === 'cli-server' && !in_array($path, ['/', '/'.basename(__FILE__)], true))) {
    http_response_code(404);
    exit;
}
if (($_GET['app-style'] ?? '') === '1') {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        http_response_code(405);
        exit;
    }
    $style = pressureAppStyle();
    $etag = '"'.hash('sha256', $style).'"';
    header('Content-Type: text/css; charset=UTF-8');
    header('Cache-Control: public, no-cache');
    header('ETag: '.$etag);
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) http_response_code(304);
    elseif ($method === 'GET') echo $style;
    exit;
}
if (($_GET['cron'] ?? '') === 'reminders') runPressureHttpCron();
if (($_GET['worker'] ?? '') === '1') {
    header('Content-Type: application/javascript; charset=UTF-8');
    echo 'const notificationText = '.jsonText([pressureText('Дневник давления'),pressureText('Пора заглянуть в дневник.')]).";\n";
    echo 'const notificationIcon = '.jsonText('?app-icon=192&v='.PRESSURE_ICON_VERSION).";\n";
    echo <<<'JS'
const journal = new URL(self.registration.scope);
self.addEventListener('install', event => event.waitUntil(self.skipWaiting()));
self.addEventListener('activate', event => event.waitUntil(self.clients.claim()));
self.addEventListener('push', event => {
  event.waitUntil(self.registration.showNotification(notificationText[0], {
    body: notificationText[1],
    icon: new URL(notificationIcon,journal).href,
    tag: 'pressure-reminder',
    renotify: true
  }));
});
self.addEventListener('notificationclick', event => {
  event.notification.close();
  event.waitUntil((async () => {
    const all=await self.clients.matchAll({type:'window',includeUncontrolled:true});
    const client=all.find(client=>new URL(client.url).pathname===journal.pathname);
    if (client) await client.focus();
    else await self.clients.openWindow(journal.href);
  })());
});
JS;
    exit;
}
if (($_GET['manifest'] ?? '') === '1') {
    header('Content-Type: application/manifest+json; charset=UTF-8');
    echo jsonText([
        'id'=>$path,'start_url'=>$path,
        'scope'=>$path,
        'name'=>pressureText('Дневник давления'),'short_name'=>pressureText('Давление'),
        'lang'=>pressureLanguage(),'display'=>'standalone','background_color'=>'#000000','theme_color'=>'#000000',
        'icons'=>[
            ['src'=>$path.'?app-icon=192&v='.PRESSURE_ICON_VERSION,'sizes'=>'192x192','type'=>'image/png','purpose'=>'any'],
            ['src'=>$path.'?app-icon=512&v='.PRESSURE_ICON_VERSION,'sizes'=>'512x512','type'=>'image/png','purpose'=>'any maskable'],
        ],
    ]);
    exit;
}
if (($_GET['app-startup'] ?? '') === '1') {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, ['GET', 'HEAD'], true)) {
        header('Allow: GET, HEAD');
        http_response_code(405);
        exit;
    }
    header('Content-Type: image/png');
    header('Cache-Control: public, max-age=86400');
    if ($method === 'GET') {
        $width = 1170;
        $height = 2532;
        $chunk = static function (string $type, string $data): string {
            return pack('N', strlen($data)) . $type . $data . pack('N', crc32($type . $data));
        };
        echo "\x89PNG\r\n\x1a\n"
            . $chunk('IHDR', pack('NNCCCCC', $width, $height, 8, 2, 0, 0, 0))
            . $chunk('IDAT', gzcompress(str_repeat("\x00", (1 + 3 * $width) * $height)))
            . $chunk('IEND', '');
    }
    exit;
}
if (isset($_GET['app-icon'])) {
    $icons = [
        180 => 'iVBORw0KGgoAAAANSUhEUgAAALQAAAC0CAIAAACyr5FlAAAH2klEQVR42u3deWwUVQDHcf603Z7SRei2la1rS5VCAQu0TcFyX4Vajio9BKHcFqkVEKigIoI2EoJEOWIQEPGAoEgQEQ+kAUkE8UgkHjFETYxGDYkGjX/4miVNfW92dlp2Zndmvsnvr903ne57n76Zece2W1JSCiGa6UYVEHAQcBBwEHAQcBBwEHAQcBBwEHAQAg4CDgIOAg4CDgIOAg4CDgIOAg5CwEHAQcBBwEHAQcBBwKGTxJS0BK/P08vv8QXiM3KIiKgKUSGiWkTluBFHYqrXk54d5+93Q04h0YmoIlFRorpcgUN8zvjMXFq9sxGVZj0RS3GI3pJmvp6ICnQijuTU+Kw8WjcCXUhWnqhM5+BITOke58+nXSN3I5IvqtQROJJTkWGGDwv6D9NxcDUx8fpiaxzcgdr6/rSbqU+ttJ/ZMfX51kQcjGdYM/5hPxx0Gw7oPMzC4UnPptksuvNIz7YZDuZNrJx/sROOxJQ02szSK4s587em4Ejw+mgwKyMq3DY4GN5wxoCHOTh8ARrMUhy+gG1wxGfk0GCWjnZk5ICDgIOAg4CDgAMc4AAHOMABDnCAAxzgAAc4wEHAQcBBwEHAEZs4ehSXgwMcckoaW1acu9L8+b8NJy/3rW4EBziuJVBRL1i0RyhJLigDBzjaMmP78Y44RAbMWQ0OcBRmjr5HkiFSseUwOMBROGXzQRXH0vd/BIfbcfQoKVdlBJM1ZiY4XI1j3PoXQ+EobdoMDvfiSB5Q9vAnf4bCUbPnNDjci6Ns1bZQMkRWf/p3fF4ROFyKo/Gjn3VwiORVNYDDjTiKl26Su4oLV6VXxj+xFxxuxLH47W9lChv2Sa8sOPIVOFyHY2B9s3oR6Vlasfzs79KL4lkXHO7CMffQRc0h0aodJ6TXCxc+Bg4X4bh95jK127h5XI14a8iSDdLr0547Bg4X4ajd1yoJqNr5bvCtnsPukt56sPUXcLgFhzQ7H0xO5YL2AouOfSO9mz1pNjhcgUOdna/bf7ZjgYmbXpYKlK3aBg7n49Ccnc+vaepYpm91o1Rg1oFz4HA+DnV2vv7wF1KZxPxSFVBS/+FdOF3W2Or82qabSqeAI9ZxaM7O3zF/nVpSXGjk3qW2qbOnK295tf3wkY/sAEdM41Bn55ec+F6z5PCVW6WSk55+pVPnEpiknzD30MVbJs8BRyzi0JydL1nWolm494Q6mdHx7zp1urt3ndScyYtuFwIOo7PzTa2/xvUZGnLC9pQ8YZt+51SD5/IWTdSZ6Y1iFwIOo7PzI9Y8r1N+6rNvSeWLGjYaPJd6VYqRLgQcRmfnUweN0jlk0Ly10iHiSmHwdIuOfR0WR1S6EEfh6FFcLh4xrj+as/P6p04bOkE6ZMW5K0YaIHfaImVF2VX9LiQin7Et4fZyOgRH3+rGhpOXjfz9dS09SyvCNvO8N76Ujrq1cn7Yoyq3vqnO9woB5n2WjtHfy+kEHMkFZcFtqybF4IalsY/vlg4cvW5XmGeigrI1n/2jOXEjriDqOgEzorOX0wk41AHsyCY4Ox82faYvVu8S9A8pUm5uFh691LGANV1IqM7DCTg0J04jlfbZ+bCJyx286vxf0uE3Fo7p1BqiYcu3SGUs6EJEBTr5nqNmz2mTKq5TDwgzd39ofIO1f+Is9XRpQ8ZrFjavC9HZbuOcp5WRzdvF56zZG7FUbj3S2UfHksYW4/crk546IBWeseMdnR8ufhnxK0XwA4rqEpXGOIdFyRhVZXCDdVzukOUf/2Hw2s/wuUO+E0x9otbcYK0Omi197wfWczgch7oERHODdd1LZ6Rio9buAofDcRTMXhn2js83Yrp6Y2h8og4cdsWRMmhk2A3Wox99QSpTu7eVZYKu+B7S+147r7/B+oEPfpIKDJzbDA5X4BDPhzobrNVFXw+d+Y0Fxm7BEZhSr7PBWl30NWHjfnC46OutQ22w1lz01Xt8HThchCPUBmt10dec1y+wb8VdOEJtsFYXfQ29/0lwuAuH5gZrzUVfXdv+BA57/0sNdYO15qIvtkO6EYe6wTrUoi9wuA5H2PVp0qIvcLgIh+YGa/1FX+Bw0b/xUjdYG1n0BQ5X4NDZyqa/6AsczsehbrCO2UVf4IjGN2Kf0vhG7Bhc9AWOKETdYB2bi77AEYWoa0Vjc9EXOKIQdYN1bC76AkeUZmh3/m+Gtv+9K8ABjmvx3FY8+ZmD4s50wdFLgxev56smwcH3kIIDHOAABzgIOAg4CDgIOMABDnCAAxzgAAc4wAEOcIADHMR2ODy+AA1m6WIDX8A+OHr5aTBLcfTy2wZHgtdHg1kZUeG2wZGYkkaDWbqjMyXNNjhE4vz9aDNrIqrapEY0C4cnPZtms+iGIz3bZjgSU700m0XXlFSvzXC0jXZk5tJypo9wZOaa14Im4qDzsHW3YS4OBjxsOrxhEY62i0tWHq1oygUlK8/stjMdR1Jyapw/n7aM9ONrvqhY++NoGxPrjo/IyhBVakHDWYEj2H9wfYnY1cT8PsNaHNyf2uEONJo4gs+3jH90bTzD1KfWmMDRTsSTns38i5F5E1FR1rOIJo6O87cJXp/oLT2+QHxGDhERVSEqRFSLSXOttsFBYjngIOAg4CDgIOAg4CDgIOAg4CDgIOAgBBwEHAQcBBwEHAQcBBwEHAQcBByEgIOAg4CDgIOAg4CDxHj+A4qJJwUHg2m8AAAAAElFTkSuQmCC',
        192 => 'iVBORw0KGgoAAAANSUhEUgAAAMAAAADACAIAAADdvvtQAAAIV0lEQVR42u2da2wUVRSA+7NsHxJoqWu37VbSpdtSXm2pgIVCpVCovC1Qy7MChVIeUl4tb0VQgoEQUBCCgTZBxUAASXgIojyUBBEwUTTBoBJjMEZNjEb94S2V2s7Mzsy2O7Mzu1/y/erOMN1zPu7cuffMaURsbEeANhNBCACBAIEAgQCBABAIEAgQCBAIAIEAgQCBAIEAEAgQCBAIEAgAgQCBAIEAgQCBABAIEAgQCBAIAIEAgQCBAIGMJybOGeV0O1weR4rX4c4EZURwXB4RKBEuBGokOj7RkZwemZYd6ckF/0jLFqETAQxTgaITkjqk9sCD9iPCKIIZRgLFdOriSMkg8YFFhFQENvQFEv9XItNyyLcxN7Uc84ciUwWKcqaSZqMRQQ5NgbAnJB2KMO/ORWpNxLR7WYQ5s2bmPebPh8yZU5shEM9cwXouCwWBuHmF9o3McIFYLQzuGqO9BYqOTySLQR6EDN7rMFagxn0ushjcmVByuo0FYpfUCnuudhUoJs5J/qyAobUfEUYuPbtJnjUWpt22FMjh8pA8S0yDXB57CpTiJXnWWFH02lMgdybJs4RA7kwEAgQCBEIgBEIgBEIgQCBAIARCIARCIAQCBAIEQiAEQiAEQiBAIEAgBEKgUBYoKrM/AiFQW8iaUlN54vbqW/9Un72bO3cDAiGQHyQXlQl1WpIxaSECIZBexmw7IhFowq6TCIRAukh4crTEHsGSi/cRCIF0UfzSQblAgtSS6QiEQBp07FNYe/0PRYEKanciEAJpMKTuNUV7BNMPXUUgBFJtk5OeJ+Y6vgQSxPYchEAI5JMBi7eo2CPImlKDQAjkk/mnv1EXqGTLWwiEQMpkz16rbo+g6tQdBEIgZWYduaUpkOCxgvEIhEBSupcvkbsyfud78h/2W7AZgRBIytSGK3JXHi+ZMffkV5IfTtr7PgIhUCvSxs6R21O2/4L4aMTmBsnPl1/9DYEQqBUT95yRC+QtrRYfZZYtkn8khEMgBHpYuTHsWbkiM96+1vRpdPcBq2/+Lfn0qbV7EQiBfFZuCHrNWNl8wJT6y5JPK969gUAI5LNyo/LE7ZbHDFy2XX5Mp9wiBEIg5cqNvKqNLY9JGV4uP6Z3RR0ChbtAipUbC8/fkx+5+MIPksPGbD+KQOEukGLlhrhhyY8ct+OYzLPv23bRntNXVBy+/vyHP07aezZp6GQEsqtAipUbyz75NTorX2GbbNYauWpJRWX+XjSzbLHU16XbEMiWAilWbgxdt0/x4Li8YvnB+TWv+nvR8gMfyf+dqQ1XLDIUIVB7Kzc65xX73Go9+rnkYGGDX1d0DhqnskdrhaEIgdpVuaFe61O0Yb/k+LrP/nR4n9B/0cI1e9T3+YM+FCFQuyo3Egc/o3JKtwnzFLY7Jlbrv+iCs9/qKRcJ4lCEQO2q3NA8ceW13yVnDd94oM3TZwsORSErkLNgfNenZwYKX5UbmvEt2/+B5Kw5x7/QmZvS3af0C9Q8FAXwWwucWqVwoSlQ6e7T/obeX5oqNzTpr/Tg1qV/ieaJnfsOk5848Y2zQhGjv5oEEczwEmjEpgYTwtpUuaFJYmGp/NzcyvWaJ+YridL0goe4VSmOiMYhQhpGAi04953RAW2u3NBD9Zm7bWi6UHn8S8lZi1pvmJg5FImQhpFAVafuGB3QlpUbmozaetjfpgtpY2crrFiul65YmjYUqbxYEoICDa7dZWg0Zx256d9O1rTl/jZdGK1Ub5Q4RHnJwIShSIQ0vCbRw154U/78HBDKD156dOAY/zbwew/xq+lCTFZ+7afSDf+p9ZdVLiGGIvGLGfF9RRhFMMN0Hahjn8LAEtujjW+5izmT/qYLefM3yhOZPXuN5lXErxfwr8xCojXad6x6XX/ThZnvSG1b9vEvHbr1pR4ofAXqOqpCZ9MFxVLGka8coqAs3PtEL73ys56N2OJN9Qoz7pHTECjcBZLvSyg+G9dc+kly2HPWfp0DgUwir+pFzaYLvSvqFN6rX/gyAiFQbkL+aM2mC/Liw1U3/nqkVwECIVAj6k0XFIsPx+44xlsZCPRwl1e16YJi8WG3CfMQCIGaC8TUmi7Iiw/nnfya98IQ6H9Umi4oFh8OWrEDgRCoFb6aLigWH8b3G4lACJSr2XTBV/EhrzYjkK6dCpXiQwRCIO2mC5rFhwiEQGpNF/QUHyIQAqk1XdBZfIhACKTcdEF/8SEC8We/FZou+Ft8iEBhLZC86YItig8RyCooNl2wfvEhAlkIXy+NWLn4EIEshLzpgvWLDxHIQig2XbB48SECWQh50wXrFx8ikLWYvO9cS4GKN9XTJxqB/CAqo9+orYeXXLy/6Py9oevs+qdYEAgQCBAIgRAIgRAIgQCBAIEQCIEQCIEQCBAIEAiBEAiBEAiBAIEAgRAIgQIhUIqX5FlCoBSvPQVyeUieJQRyeWwpUJTTTfIsUVfpdNtSoJg4J8mzAiIRthRIEJmWTf6CTFq2oSk2ViBHcjopDPIEKDndxgJFxyeSwuAiUmBjgQQdUnuQxWAhgm90fg0XKDohiUQGbfhJSLK9QA9WFDPIZTDWDzNMSK4ZAsV06hKZlkNGzX34yhFhDxGBuJGF5M3LVIEeLEynklezlp5TTUureQLhUOjZY7ZA/93LmA8ZNu8x7c4VNIGa5tQ8lxnxzGXOrDn4AjUPRawxBmq10PyBJ/gCNe91NO6Xsefapl1SETqjdyqsLlDL2o8op9vh8jhSvA53JigjguPyiEAZWqFhS4HApiAQIBAgECAQIBAAAgECAQIBAgEgECAQIBAgEAACAQIBAgECASAQIBAgECAQIBAAAgECAQIBAgEgECAQIBCENP8CwCMTck0/GwYAAAAASUVORK5CYII=',
        512 => 'iVBORw0KGgoAAAANSUhEUgAAAgAAAAIACAIAAAB7GkOtAAAZp0lEQVR42u3da5CV5WHA8Xx0YVEWdnFZFvfCZQ0sRVx1oagkLkV3SYKCXAK6AYJrslzMrjegghMNjsaorZdpoUkhyQgmKuPdVjEabAtjKkSraTvaTo21o9OLyYc4rdMPfRHHiiyc5TnnvO97zvub+X317PE953n+nPfyPJ87+eThAGTQ5xwCAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAFwFAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAEAAABAEAAABAAAAQAAAEAQAAAEABOUNXJw0cOq6oeVlUDGVAdfeEPfe2NfQHIluEjK6vrho5uHFI/cUjD5IrmqSdNaDtp4tmQRRPaoiEQDYRoOESDIhoaH4XBRCEAZST6907lqacNGdtyaLo35uG4DiVhbEs0ZA79UDCBCECpzvsjRg2ta65ommJIQ2AMmqZEgygaSuYTASgRp1RV1jZUNLYavVCwEjS2RsMqGlxmGAFI7amemqFjxjunD8W7ZhANsWigmW0EIF1ne4bUTzQ+IR7RcHNeSABScVfP0PoJBiTELxp67hoSgMQMrW10wgcSPilU22guEoB4z/mMrHWZF9JziTgakuYlAYjlH/6jmww5SN0ZodFNZicBKOY//IePHNIwyUiDlF4cbpg0zFUBASiGyuq6inHTjDFI9emgcdMOLSlhyhKAQs7+p55maEGpiAasWUsACnTSv67ZiIISuyRQ12zuEoC8Z/8x440lKMkGjBlvBhOAfGZ/D3lBSTdggnlMAPzbH/wOQACc9wfXAxAA9/yA+4IEgCPu9zdaoAwb4PkAAcj5rK+nvaBcnxHznLAAHI+VHqC814owywmAVd4gqxeErRknAAOu8GxsQBZYO1oAPsv6/pCViwGNrWY8AThyby8DA7JzIsg+YgLwyb6+dnaEbJnQZj9hAfjon/92dYcM/giot0xQ5gMwbMQoIwEyejV4xCgByPaN//UTDQPI6GMB9RMFIMP//K+qMQYg0z8CqmoEwILPQCavBGR7segMB+CUKjf/gNuBoqlAALK36mdtg28/EE0FAuDRX8CDwQLg7k/A/aACYMdHoPwvBWd1z8iMBqCiaYovPfDxWaCmKQKQndv/q33jgSMfCKgWAHu+A5m8FyiTu8ZnMQBDxrb4ugNHLAsxtkUAsnEBoHmqrztwxGWA5qkCkI3V/33dgaNkcIeAzAWgsrrOFx0Y4DJAdZ0AlPsTAKPt/ggM9DTA6EYBsAEAkMnrwNnbHiB7AWiY7IsODBCAhskC4BYgwI1AAlCO7AEADGxCmwCUtyrfcuCYd4KeXCUAHgIAPAogAJaBAzIja0vCZS0ANb7iwLEDUCMAAgAIgAAIACAAAiAAgAAIgAAAAiAAAgAIgAAIACAAAiAAgAAIgAAAAiAAAgAIgAAIACAAAiAAgAAIgAAAAiAAAgAIgAAIACAAAiAAgAAIgAAAAiAAAgAIgAAIACAAAiAAgAAIgAAAAiAAvuKAAAgAgAAIAIAACAAgAAIgAIAACIAAAAIgAAIACIAACAAgAAIgAIAACIAAAAIgAAIACIAACAAgAAIgAIAACIAAAAIgAAIACIAACAAgAAIgAIAACIAAAAIgAAIACIAACAAgAAIgAIAACIAAAAIgAAJQGsb+wVdn3/j95Q/84qrn3+nb+27PY7+ad+fDk7/6LUcGARAAAShbVW2zL7n70U1/978DWrX7lYkLvuEoIQACIADlpuGiy9bueetYs/8nZqy71bFCAARAAMpHzYyuq55/J+fsf9iZqzY5YgiAAAhAmVj8Z3sGOftHrn/ptyPPuchBQwAEQABKXsulvYOf/Q/rvOXHjhsCIAACUPKW/OBnJxqAa/7mPx03BEAABKC0NXZ2n+jsf9j4i69w9BAAARCAEnbJPY+FBaBj8zZHDwEQAAEoVaNnzQ+b/SMrHzroACIAAiAAparr1p3BAYhUtc12DBEAARCA0jPirDk3vPJhPgE4Y8UGhxEBEAABKD0dm7flM/tH5t2122FEAARAAErM0Em/f+2+/8ozAOuee9uRRAAEQABKzLlX35nn7H9Y/ewlDiYCIAACUErW7fl1QQIws/8OBxMBEAABKBlnf/Omgsz+kWU7fu54IgACIAAl48rHflWoAGw88EFFS7tDigAIgACUgN/rvq5Qs/9hpy9c7agiAAIgACVg+a6XChuAC2/e4agiAAIgAGkXsPJzTj2Pvu7AIgACIABpF7Dy82DUzOhybBEAARCA9Ape+Tmns6680eFFAARAANIreOXnnBbc94TDiwAIgACkVD4rP+fU/+J7jjACIAACkFJ5rvycU2NXt4OMAAiAAKRO/is/5zRr/T2OMwIgAAKQOvmv/JxT9879jjMCIAACkC4FWfl5MIZNOc/RRgAEQABSpFArP+fUuqzf0UYABEAAUqRQKz/nNPe2XY42AiAAApAWBVz5Oafep990wBEAARCAtCjgys+DUXv+JY45AiAAApC8gq/8nNP0Nbc47AiAAAhA8gq+8nNOi7c967AjAAIgAAkrxsrPOV23/zeOPAIgAAKQsHxWfl5w35N9e98N+2/HX3yFg48ACIAAJCbPlZ+bv7Ri/r2Ph/23HZu3Of4IgAAIQGLyWfl56Y6fR6/Q1rM57D9f+dBBxx8BEAABSEaeKz9/fvHa6EWqp3cGv0JV22yfAgIgAAKQgHxWfl7505c/eZ2eR14Le5EzVmzwKSAAAiAAcctz5edPz91zbtoe9iLz7trtg0AABEAA4pbPys/ffPIfC3Ij6brn3vZBIAACIACxynPl5/Y1Wz7zghte/l3YS9XPXuLjQAAEQADik8/Kz996/p2jX3Dp9hfCXm1m/x0+DgRAAAQgPvms/Hz+dX989AvO7Ls97NWWfXQvKQiAAAhAHPJZ+fn6l3474H5e9R2Lw15w44EPKlrafSgIgAAIQBzyWfn5D779g2O97No9b4W95ukLV/tQEAABEICiy3Pl5+r2zmO98lfufDjsNS+8eYfPBQEQAAEounxWfv7S7T85zitPXb4+7GV7Hn3d54IACIAAFFeeKz+PuWDhcV58+Jkdwa9cM6PLp4MACIAAFFGeKz/nfP2VDx4Ie/GzrrzRp4MACIAAFEv+Kz/nfrp409bQujzhA0IABEAAiiX/lZ9zGjdvVdjr97/4ng8IARAAASiKgqz8PBjX7ns/7E80dnX7mBAAARCAwivUys85Ldr6TNhfmbX+Hh8TAiAAAlBgBVz5Oaf21VvC/kr3zv3pvXtqwTejPs397gNzb9t1/rV/ZDdjARAAASgZBVz5Oafa8y4O/lsDLjKR+Kp5Vz3/ztFvdc1f/vP0tbf4agmAAAhAqhV85eecep96I+xvtS7rT89xq27v/NrO/cd/w5f96MXjPxuBAAiAACT8b9jCrvxcvOsNc2/blZKDNnzaBVc+/veDec83vPrhzP7v+ZoJgAAIQBoVfOXnnCYv7Qv7c71Pv5mSg7Zo24ldyvZTQAAEQABSpxgrP+dU2Xpu8B+tPf+SxA9a62VXB7xzPwUEQAAEIF2KtPJzTt337wv7o9PXJH9lddmOnwcfND8FBEAABCAVirfyc06zrr877I8u3vZssgctn7uY/BQQAAEQgLQo3srPg1h36PKwv3vd/t8ke9AuuOFP8wyAnwICIAACkPSzS8Vc+Xkw+va+G/ank33Mau2z/1KQAPgpIAACIACJKfbKzznNv/fxsL/esXlbUgdt0pKrCjX7+ykgAAIgAMmIYeXnnNp6NgcuPfTQwaSO26V/8nTBA+CngAAIgADEKoaVn3M/STu9M/g9VLXNTmDFpLPnFGP291NAAARAAOIT28rPOfU88loMy8+l4ZFpPwUEQAAEIBViW/k5pzk3bQ97G/Pu2l1az0z4KSAAAiAAyYtz5efi3Ym07rm3Yz5u4+ddEc/s76eAAAiAABRLnCs/D8aGl38X9mbqZy+J87h95c6H4wyAnwICIAACUGDxr/yc09LtL4S9mZn9d8R23CpbZwaHyk8BARAAAUiF+Fd+zmlm3+1h72dZgW5GGoxzer+TyOzvp4AACIAAFEz8Kz/nVN+xOOz9bDzwQUVLezzHbcVP/jbZAPgpIAACkEwAhk05r2ZGVxlIZOXnQS2usOetsHd1+sLVMUwfp81Zmvjs/5mfAuXxhfxEsXf6FAABOGFjOhZ13vLj1X/xT+kZ/AnKZ+Xn4l1fvfDmHTEE4KItP/IFKLZooEXDLRp0AiAAyQcgmlmMyUKt/JzT1OXrw95Vz6OvxxCAq//q330BYlOMqAuAAMRxX0q5ynPl55yGn9kR/N5qZnQV9b2dsWJDPqdrfHlC1hrZ/oIACEAyAVhw35NGYMFXfs5p5YMHwt7bWVfeWNQ3ls/mXzUz5s7s/94Nr37oK5TIcrMCIAAxrU9pKOb7eNqmraFv74l0bv615Pt7Pr6YdMFCPwUCRINRAAQg1gB844l/MPCKsfJzTuPmrQp7e/0vvpfOzb+mXH7NEY87+ClwgqLBKAACEF8AopnOqCvSys+Dce2+98PeZGNXd9o2//rWC/82wH1lfgok9I8PARCAVCz2W3IKuPJzTou2PhP2Jmetvydtm38d565ZPwUGLxqSAiAAMQUgn0WSy1JhV37OqX31lrD32b1zf9o2/zr+ZXM/BQYpGpICIAAxBeBL333AkEtw05V8rrgW/FHSfDb/6r5/36AWQfJTIOf9x999QAAEIKYAfHHjfYZcUVd+zqn3qTfC3m3rsv70rJrX1jPYO1P9FDi+aEgKgADEFIDPL15ryBV15efinYWbe9uulGz+dd3+31S0nHNi66H6KVDkS1ACIAAe+k9+5eecJi/tC3vDvU+/mZLNv+YGnbXwU+Bo0WB0G6gAxBoAZ4EOO++aOxMJQGXrucHvufb8S9Kw+VfT3OXhWyP4KVCE8z8CIAAnYNXuVzM+8Jb/5BcJLt3eff++sLc9fc0tiW/+tWr3K/muQeunwMdH8lVLQQhAAgGo+8KCdc+9neVVeUfN/HKCAZh1/d1h73zxtmcT3/xrxlW3FWaXtGz/FIgGYDQMBUAAklkN9NRzvxL879CStuyHL1ZP70xw9o80dl4efPU12c2/bnjlw1PO+GLBtqPI6k+BaOhFA9BqoAKQ8IYwZ3/j219/+JcZGXUrfvpy2xWbUrKBX9/ed8P+L8ZffEWCm3/Nv+exgh+K6EOJPpqMfAmj4RYNOhvCCECKtoSsmdH1+UVrp63cWK5OX7hmZHtnSqb+w+bf+3jYDNKxeVuCm3+1XNpbpAMSfUDRx1TGX8JoiBV1XwcBEABKRvCi3CsfOpjUfcC9T7/hg7MpvAAIAPmqnt4Z/M/wqrbZiWz+VaQF6RAAARCAzOl55LX41y/Kc/Mvn5oACIAAUABzbtoeNhHPu2t3gpt/IQACIADkq+XS3uBbyBPf/AsBEAABIC/Bj+PWz16S+OZfCIAACADhlm5/IWxGntl/R0o2/0IABEAACFoOoe/2wOeZT3wf4+Jt/oUACIAAcMLqOxaHzcgbD3xQ0dKeqs2/EAABEABO8Lz8nrfC5uXTF64e/F+JZ/MvBEAABIA41uW/8OYdg/8rcW7+hQAIgAAwKFOXrw+bmnsefX2QfyL+zb8QAAEQAHIbfmZHHo/mdhX1R0aem38hAAIgAOSw8sEDYbPzWVfmPjuf7OZfCIAACADH07Fpa9gEveC+J3K+eBo2/0IABEAAGNi4eavCJuj+F9/L+eIp2fwLARAAAWBg1+57P2yabuzqPs7Lpm3zLwRAAASAz1q09ZlirNGfzs2/EAABEAD+X/vqLYGP6e7cf5yXtfmXAAiAAJB2+azUP2zKeQO+ps2/BEAABIDS0PvUG2GTdeuy/gFf0OZfAiAAAkBp6Lp1Z+DDurftKuxPCpt/CYAACACxmry0L/R8/ZtHv5rNvwRAAASAklHZem7wlF17/iWfeTWbfwmAAAgApaT7/n1hs/b0Nbd8+nVs/iUAAiAAlJhZ198dNmsv3vbsp1/H5l8CIAACQIlp7Lw8eNX+T17E5l8CIAACQEnq2/tu2Nw9/uIrDr+Czb8EQAAEgJI0/97Hw+bujs3bDr+Czb8EQAAEgJLU1rM5bPpe+dDBk2z+JQACIACUrurpncEzeFXbbJt/CYAACAAlrOeR18Jm8DNWbLD5lwAIgABQwubctD1sEp93126bfwmAAAgAJazl0t6wSXzdc2/b/EsABEAAKG3BZ3Js/iUAAiAAlLal21+IMwA2/xIAARAA0mJm3+2xzf42/xIAARAAUqS+Y3FsAbD5lwAIgACQLmv3vBVPAGz+JQACIACkSz6PdNn8SwAEQAAoYVOXr48hADb/EgABEABSZ/iZHcWe/W3+JQACIACk1MoHDxQ1ADb/EgABEABSqmPT1qIGwOZfAiAAAkBKjZu3qnizv82/BEAABIBUu3bf+0UKgM2/BEAABIBUW7T1mWLM/jb/EgABEADSrn31lmIEwOZfAiAAAkDa1Z53cTECYPMvARAAAaAE9D71RmFnf5t/CYAACACloevWnYUNgM2/BEAABIDSMHlpXwFnf5t/CYAACAAlo7L1XJt/IQAC4FueUd3377P5FwIgAGTRrOvvtvkXAiAAZFFj5+U2/0IABICM6tv7rs2/EAABIIvm3/u4zb8QAAEgi9p6Ntv8CwEQALKoenqnzb8QAAEgo3oeec3mXwiAAJBFc27abvMvBEAAyKKWS3tt/oUACAAZteHl39n8CwEQALLoq3/+vM2/EAABIIumrdx4ogHounWn4yYAAiAAlIOvP3Rw8LP/xoP/PWrmlx00ARAAAaAcNM392g2vfjjIALSv2eKICYAACADlo3XZ1X/4y//JOft/Yf29jpUACIAAUG4aLrps+a6XjjX1r9vz66nL1ztKAiAAAkAZ/xToX3Dfk1f97F8Pz/vX/PV/LPvh3nN6v+PICIAACABZUdHSPmTSDMdBAARAAAABEAABAARAAAQAEAABEABAAARAAAABEAABAARAAAQAEAABEABAAARAAAABEAABAARAAAQAEAABEABAAARAAAABEAABAARAAAQAEAABEABAAARAAAABEAABAARAAAQAEAABEABAAAQAQAAEAEAABAAQAAEQAEAABEAAAAEQAAEABEAABAAQAAEQAEAABEAAAAEQAAEABEAABAAQAAEQAEAABEAAAAEQAAEABEAABAAQAAEQAEAABEAAAAEQgAIEoNpXHDh2AKoFoHwNH+krDhxLNEUIQBmr8hUHjhmAk6sEoJydNKHNtxwYwIS2rM2HmQtARfNUX3TgaNHkIABlbkjDZF904GjR5CAA5R6A+om+6MAAAaifKABlbujoRl904GjR5CAAZa6yus4XHThaNDkIgEcBAA8BCIAbgQC3AAlAWV0HHtvi6w4ccQV4bIsAZOMywKmn+boDR1wAOPU0AbAkHJBFWVsGLrsBOHQZoGmKbzzw8QWApinZnAkzGoChdc2+9MDHTwDUNQtAls4CjRjlSw98fP5nxCgByNhZoMZW33sgmgoyOw1mNwCVtQ2++kA0FQhA9pxSZW8AyLoJbdFUIACZvBQ8ZrwBAJm+/DtmfJbnwEwHYFhVjQEA2b79v0YAssv2AJDd5R+ytwGAALgfFMj03Z8C8KkrAfUTjATI3Nn/+glmPwH4aIcAtwNB1m7+yd7q/wJwjB8BtfaJhCz987+20bwnAB4MBo/+CkDmDRtZa2BAJq79jqw14wnAUSeCRjcZG1DmJ39GN5nrBOAYjwU0TDJCoGxv/G+YZJYTgGOfCBo+smLcNOMEyvDU/7hpw9z5IwA5VgmtrjNUoPxEQ9v8JgB2jYfszf6Z3PNdAOwZCZm/8JvVHR8FwGLRkO3ZP9sLPgtAPg2wTBCU9OxvwR8B8DsA/NsfAXA9AJz3RwDcFwTu+REABvd8gGfEIP1Pe7nfXwCK9ZywtSIgzSs9eNZXAKwZB9k76W+VNwGIbe1o+wdAWk77NLZa4VkAkthHzF6SkKAJbfb2EoAk9xO2pzwkc86nfoJ9fQUgBWeERowaUj/RgISYLvbWT4wGnZlHANKUgaqaQ48NOykExTvhM2Z8NNDMNgKQVqdUVdY2uEQMhb3MGw2raHCZYQSgZM4LDa1rrmiaYvRC4LzfNCUaRM72CEBJnxqqrjz1tCFjWyqapxrSkGPSb54aDZZoyEQDx+whAOV211Bldd3Q0Y1D6icOaZh8KAmuGZDhc/qHpvuGydFwiAbFoSUc3NUjANlTFX3vo3/vDKuqgQyo/miid0JfAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQAQAEcBQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAQAAcBQABAEAAABAAAAQAAAEAQAAAEAAABAAAAQBAAAAQAAAEAAABAEAAABAAAAQAAAEAQAAAEAAABuH/AC50JyQXRqNIAAAAAElFTkSuQmCC'
    ];
    $size = $_GET['app-icon'];
    if (!is_string($size) || !isset($icons[$size])) {
        http_response_code(404);
        exit;
    }
    header('Content-Type: image/png');
    header('Cache-Control: public, max-age=86400');
    echo base64_decode($icons[$size]);
    exit;
}
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('pressure_' . substr(hash('sha256', __FILE__), 0, 12));
session_set_cookie_params(['path'=>$path,'secure'=>$secure,'httponly'=>true,'samesite'=>'Strict']);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(24));

final class JournalError extends RuntimeException {}
final class JournalSignInRequired extends RuntimeException {}
final class PressureAccessDenied extends RuntimeException
{
    public function __construct(string $text, public string $reason = 'forbidden') { parent::__construct($text); }
}

function reject(bool $condition, string $message): void
{
    if ($condition) {
        throw new JournalError($message);
    }
}

function jsonText($value): string
{
    return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

function outputJson(array $value, int $status = 200): void
{
    http_response_code($status);
    if (isset($value['error'])) $value['error']=pressureText($value['error']);
    header('Content-Type: application/json; charset=UTF-8');
    echo jsonText($value);
    exit;
}

function pressureBuild(): string
{
    return hash_file('sha256', __FILE__) ?: '';
}

function dataPath(): string
{
    $root = realpath($_SERVER['DOCUMENT_ROOT'] ?: __DIR__);
    if (!$root || $root === '/') {
        throw new RuntimeException('Invalid document root');
    }
    $configured = getenv('PRESSURE_DATA') ?: dirname($root) . '/.pressure-' . substr(hash('sha256', __FILE__), 0, 12) . '/journal.json';
    if ($configured[0] !== '/' || !str_ends_with($configured, '.json')) {
        throw new RuntimeException('Invalid JSON path');
    }
    $dir = dirname($configured);
    $ancestor = $dir;
    while (!is_dir($ancestor) && dirname($ancestor) !== $ancestor) {
        $ancestor = dirname($ancestor);
    }
    $parent = realpath($ancestor);
    if (!$parent || $parent === $root || str_starts_with($parent, $root.'/') || preg_match('~(?:^|/)\.\.(?:/|$)~', $dir)) {
        throw new RuntimeException('Storage must be outside the web root');
    }
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        throw new RuntimeException('Could not create storage');
    }
    $dir = realpath($dir);
    $file = $dir . '/' . basename($configured);
    if (!$dir || $dir === $root || str_starts_with($dir, $root.'/') || is_link($file) || is_link($file.'.lock')) {
        throw new RuntimeException('Unsafe storage path');
    }
    return $file;
}

function withPressureStore(string $file, callable $create, callable $run, int $limit = 12_000_000)
{
    if (is_link($file) || is_link($file.'.lock')) {
        throw new RuntimeException('Unexpected storage symlink');
    }
    $previousMask = umask(0077);
    try {
        $lock = fopen($file.'.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX)) {
            throw new RuntimeException('Could not lock journal');
        }
        try {
            $state = is_file($file)
                ? json_decode((string) file_get_contents($file, false, null, 0, $limit+1), true, 512, JSON_THROW_ON_ERROR)
                : $create();
            if (($state['schema'] ?? null) !== 1) {
                throw new RuntimeException('Invalid journal');
            }
            $before = $state;
            $result = $run($state);
            if ($before !== $state) {
                $encoded = jsonText($state);
                reject(strlen($encoded) > $limit, 'Хранилище заполнено.');
                $temp = tempnam(dirname($file), '.pressure-save-');
                if ($temp === false) {
                    throw new RuntimeException('Could not create temporary file');
                }
                try {
                    if (file_put_contents($temp, $encoded) !== strlen($encoded) || !rename($temp, $file)) {
                        throw new RuntimeException('Could not save journal');
                    }
                } finally {
                    if (is_file($temp)) {
                        unlink($temp);
                    }
                }
            }
            return $result;
        } finally {
            fclose($lock);
        }
    } finally {
        umask($previousMask);
    }
}

function withJournal(callable $run, ?string $file = null)
{
    $context = $GLOBALS['pressureContext'] ?? null;
    return withPressureStore($file ?? ($context['file'] ?? dataPath()),
        static fn(): array => ['schema'=>1,'password'=>'','attempts'=>[],'entries'=>[]],
        static function (array &$state) use ($run,$context,$file) {
            if (!is_array($state['entries'] ?? null)) {
                throw new RuntimeException('Invalid journal entries');
            }
            if ($context && $file === null) {
                assertPressureAccess($context);
            }
            $stored = $state;
            prepareMedicineCatalog($state);
            $hydrated = $state;
            $result = $run($state);
            if ($state === $hydrated) $state = $stored;
            return $result;
        });
}

function pressureRememberCookie(): string
{
    return 'pressure_remember_' . substr(hash('sha256', __FILE__), 0, 12);
}

function pressureRememberDefault(): bool
{
    return ($_COOKIE[pressureRememberCookie()] ?? '') !== 'off';
}

function pressureRememberChoice(array $input): bool
{
    $enabled = $input['remember'] ?? pressureRememberDefault();
    reject(!is_bool($enabled), 'Проверьте настройку автовхода.');
    return $enabled;
}

function pressureDeviceKey(): string
{
    $token = $_COOKIE[pressureRememberCookie()] ?? '';
    return is_string($token) && preg_match('/^[a-f0-9]{64}$/D', $token) ? hash('sha256', $token) : '';
}

function pressureDeviceStore(callable $run)
{
    return withPressureStore(dataPath().'.sessions.json', static fn(): array => ['schema'=>1,'devices'=>[]],
        static function (array &$store) use ($run) {
            if (!is_array($store['devices'] ?? null)) throw new RuntimeException('Invalid remembered device storage');
            return $run($store['devices']);
        });
}

function pressureRememberedDevice(): ?array
{
    static $devices = [];
    $key = pressureDeviceKey();
    if ($key === '') return null;
    if (!array_key_exists($key, $devices)) {
        $devices[$key] = null;
        try {
            if (is_file(dataPath().'.sessions.json')) {
                $devices[$key] = pressureDeviceStore(static fn(array $rows): ?array => $rows[$key] ?? null);
            }
        } catch (Throwable $error) {
            error_log('Pressure remembered sign-in: '.$error->getMessage());
        }
    }
    $device = $devices[$key];
    return ($device['expires'] ?? 0) > time() ? $device : null;
}

function pressureRemembers(string $subject, string $hash): bool
{
    $device = pressureRememberedDevice();
    return $hash !== '' && ($device['subject'] ?? null) === $subject
        && hash_equals(hash('sha256', $hash), $device['proof'] ?? '');
}

function writePressureRememberCookie(string $value, int $expires): void
{
    $name = pressureRememberCookie();
    if (!setcookie($name, $value, [
        'expires'=>$expires, 'path'=>session_get_cookie_params()['path'],
        'secure'=>true, 'httponly'=>true, 'samesite'=>'Strict',
    ])) throw new RuntimeException('Could not send remembered sign-in cookie');
    if ($value === '') unset($_COOKIE[$name]);
    else $_COOKIE[$name] = $value;
}

function forgetPressureDevice(bool $disable = false): void
{
    $_SESSION['rememberConfigured'] = true;
    $key = pressureDeviceKey();
    if ($key !== '' && is_file(dataPath().'.sessions.json')) {
        pressureDeviceStore(static function (array &$devices) use ($key): void { unset($devices[$key]); });
    }
    if ($disable) writePressureRememberCookie('off', time()+365*86400);
    elseif (isset($_COOKIE[pressureRememberCookie()]) && pressureRememberDefault()) writePressureRememberCookie('', 1);
}

function rememberPressureDevice(string $subject, string $hash): void
{
    $_SESSION['rememberConfigured'] = true;
    $previous = pressureDeviceKey();
    $token = bin2hex(random_bytes(32));
    $now = time();
    $expires = $now+30*86400;
    pressureDeviceStore(static function (array &$devices) use ($previous,$token,$subject,$hash,$now,$expires): void {
        $devices = array_filter($devices, static fn(array $device): bool => $device['expires'] > $now);
        unset($devices[$previous]);
        $devices[hash('sha256', $token)] = ['subject'=>$subject,'proof'=>hash('sha256', $hash),'expires'=>$expires];
    });
    writePressureRememberCookie($token, $expires);
}

function applyPressureRememberChoice(string $subject, string $hash, bool $enabled): void
{
    try {
        if ($enabled) rememberPressureDevice($subject, $hash);
        else forgetPressureDevice(true);
    } catch (Throwable $error) {
        error_log('Pressure remembered sign-in: '.$error->getMessage());
    }
}

function pressureOwnerLogin(string $hash): void
{
    session_regenerate_id(true);
    unset($_SESSION['profile']);
    $_SESSION['owner'] = hash('sha256', $hash);
}

function signedIn(array $state): bool
{
    if (isset($GLOBALS['pressureContext'])) {
        return true;
    }
    $hash = $state['password'];
    return $hash !== '' && ((is_string($_SESSION['owner'] ?? null)
        && hash_equals(hash('sha256', $hash), $_SESSION['owner'])) || pressureRemembers('owner', $hash));
}

function stringField(array $in, string $name, int $bytes): string
{
    $value = $in[$name] ?? '';
    reject(!is_string($value) || strlen($value) > $bytes || !preg_match('//u', $value), 'Проверьте длину полей.');
    return trim($value);
}

function reading(array $in, string $name, int $max, bool $optional = false): ?int
{
    $value = stringField($in, $name, 8);
    if ($optional && $value === '') {
        return null;
    }
    reject(!preg_match('/^[0-9]{1,3}$/D', $value) || (int)$value < 1 || (int)$value > $max, 'Проверьте цифры с тонометра.');
    return (int)$value;
}

function entryRecord(array $in): array
{
    $type = stringField($in, 'type', 12);
    reject(!in_array($type, ['reading','dose'], true), 'Выберите тип записи.');
    $at = stringField($in, 'at', 20);
    $timezone = stringField($in, 'timezone', 100) ?: 'Europe/Riga';
    static $zones;
    $zones ??= array_fill_keys(DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC), true);
    reject(!isset($zones[$timezone]), 'Браузер передал неизвестный часовой пояс.');
    $zone = new DateTimeZone($timezone);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $at, $zone);
    reject(!$date || $date->format('Y-m-d\TH:i') !== $at, 'Проверьте дату и время в выбранном часовом поясе.');
    $timestamp = $in['timestamp'] ?? $date->getTimestamp();
    reject(!is_int($timestamp) || abs($timestamp) > 400000000000
        || (new DateTimeImmutable('@'.$timestamp))->setTimezone($zone)->format('Y-m-d\TH:i') !== $at,
        'Время не совпадает с часовым поясом устройства. Проверьте настройку часов.');
    $note = stringField($in, 'note', 2000);
    $tags = preg_split('/\s*,\s*/u', stringField($in, 'tags', 480), -1, PREG_SPLIT_NO_EMPTY);
    reject(count($tags) > 10, 'Добавьте не более десяти меток.');
    $entry = compact('type','at','timestamp','timezone','note') + ['tags'=>array_values(array_unique($tags))];
    if ($type === 'dose') {
        $name = stringField($in, 'name', 200);
        $dose = stringField($in, 'dose', 120);
        reject($name === '' || $dose === '', 'Укажите препарат и принятую дозу.');
        return $entry + compact('name','dose');
    }
    $systolic = reading($in, 'systolic', 400);
    $diastolic = reading($in, 'diastolic', 300);
    reject($systolic <= $diastolic, 'Верхнее давление должно быть больше нижнего.');
    $pulse = reading($in, 'pulse', 350, true);
    return $entry + compact('systolic','diastolic','pulse');
}

function csvCell($value): string
{
    $text = (string)$value;
    return preg_match('/^[\x00-\x20]*[=+@-]|^[\t\r\n]/', $text) ? "'".$text : $text;
}

function prepareMedicineCatalog(array &$state): void
{
    if (isset($state['medicines'])) {
        return;
    }
    $state['medicines'] = [];
    foreach ($state['entries'] as &$entry) {
        if ($entry['type'] !== 'dose') {
            continue;
        }
        $name = $entry['name'];
        $id = substr(hash('sha256', 'legacy-medicine:'.$name), 0, 24);
        $state['medicines'][$id] ??= ['name'=>$name,'usualDose'=>'','comment'=>'','archived'=>false];
        $entry['medicineId'] = $id;
    }
    unset($entry);
}

function medicineRecord(array $in, bool $archived): array
{
    $name = stringField($in, 'name', 200);
    $usualDose = stringField($in, 'usualDose', 120);
    $comment = stringField($in, 'comment', 2000);
    reject($name === '' || !preg_match('/^[^\p{Cc}]+$/uD', $name)
        || ($usualDose !== '' && !preg_match('/^[^\p{Cc}]+$/uD', $usualDose)), 'Укажите название препарата и проверьте дозу.');
    return compact('name','usualDose','comment','archived');
}

function checkMedicineId(string $id): void
{
    reject($id !== '' && !preg_match('/^[a-f0-9]{24}$/D', $id), 'Препарат не найден.');
}

function dosePlanClock(): DateTimeImmutable
{
    $timezone = $_GET['timezone'] ?? '';
    $valid = is_string($timezone) && in_array($timezone, DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC), true);
    return new DateTimeImmutable('now', new DateTimeZone($valid ? $timezone : 'Europe/Riga'));
}

function dosePlanAt(array $state, string $day): array
{
    foreach (array_reverse($state['dosePlan'] ?? [], true) as $date => $plan) {
        if ($date <= $day) return $plan;
    }
    return ['enabled'=>false,'slots'=>[]];
}

function saveDosePlan(array &$state, string $day, array $plan): void
{
    $state['dosePlan'][$day] = $plan;
    ksort($state['dosePlan']);
    $state['dosePlan'] = array_slice($state['dosePlan'], -32, null, true);
}

function dosePlanSlot(array $input, array $medicines): array
{
    $medicineId = stringField($input, 'medicineId', 24);
    $period = stringField($input, 'period', 12);
    $dose = stringField($input, 'dose', 120);
    reject(!isset($medicines[$medicineId]) || !in_array($period, PRESSURE_DOSE_PERIODS, true)
        || !preg_match('/^[^\p{Cc}]+$/uD', $dose), 'Укажите препарат, время дня и дозу.');
    return compact('medicineId','period','dose');
}

function restoreDosePlan($history, array $medicines): array
{
    reject(!is_array($history) || count($history) > 32, 'Проверьте план приёма лекарств.');
    foreach ($history as $day => &$plan) {
        $date = is_string($day) ? DateTimeImmutable::createFromFormat('!Y-m-d', $day) : false;
        reject(!$date || $date->format('Y-m-d') !== $day || !is_array($plan) || !is_bool($plan['enabled'] ?? null)
            || !is_array($plan['slots'] ?? null) || count($plan['slots']) > 48, 'Проверьте план приёма лекарств.');
        $slots = [];
        $scheduled = [];
        foreach ($plan['slots'] as $id => $input) {
            reject(!is_string($id) || !preg_match('/^[a-f0-9]{24}$/D', $id) || !is_array($input), 'Проверьте план приёма лекарств.');
            $slot = dosePlanSlot($input, $medicines);
            $key = $slot['medicineId'].':'.$slot['period'];
            reject(isset($scheduled[$key]), 'Этот приём уже есть в плане.');
            $scheduled[$key] = true;
            $slots[$id] = $slot;
        }
        $plan = ['enabled'=>$plan['enabled'] && $slots !== [],'slots'=>$slots];
    }
    unset($plan);
    ksort($history);
    return $history;
}

function indexPlanDoses(array $state, DateTimeImmutable $now, DateTimeImmutable $start): array
{
    $doses = [];
    $catalog = [];
    foreach ($state['medicines'] as $id => $medicine) {
        $catalog[$medicine['name']] = $id;
    }
    $from = $start->getTimestamp();
    $until = $now->getTimestamp();
    foreach ($state['entries'] as $id => $entry) {
        if ($entry['type'] !== 'dose' || $entry['timestamp'] < $from || $entry['timestamp'] > $until) continue;
        $medicine = $entry['medicineId'] ?? $catalog[$entry['name']] ?? null;
        if ($medicine === null) continue;
        $local = $now->setTimestamp($entry['timestamp']);
        $hour = (int)$local->format('G');
        $period = $hour < 12 ? 'morning' : ($hour < 17 ? 'day' : 'evening');
        $doses[$local->format('Y-m-d')][$medicine][] = [
            'id'=>$id,'period'=>$period,'slot'=>$entry['planSlot'] ?? null,'timestamp'=>$entry['timestamp'],
        ];
    }
    return $doses;
}

function matchPlanDoses(array $slots, array $byMedicine): array
{
    $counts = array_count_values(array_column($slots, 'medicineId'));
    $matched = [];
    foreach ($byMedicine as $medicine => $doses) {
        if (!isset($counts[$medicine])) continue;
        usort($doses, static fn(array $a, array $b): int => $a['timestamp'] <=> $b['timestamp'] ?: strcmp($a['id'], $b['id']));
        foreach ($doses as $dose) {
            $id = $dose['slot'];
            if ($id !== null && ($slots[$id]['medicineId'] ?? null) === $medicine) $matched[$id] ??= $dose['id'];
        }
        foreach ($doses as $dose) {
            if ($dose['slot'] !== null) continue;
            foreach ($slots as $id => $slot) {
                if (isset($matched[$id]) || $slot['medicineId'] !== $medicine) continue;
                if ($counts[$medicine] === 1 || $dose['period'] === $slot['period']) {
                    $matched[$id] = $dose['id'];
                    break;
                }
            }
        }
    }
    return $matched;
}

function dosePlanSummary(array $state): array
{
    $now = dosePlanClock();
    $day = $now->format('Y-m-d');
    $plan = dosePlanAt($state, $day);
    $result = ['day'=>$day,'enabled'=>$plan['enabled'],'slots'=>(object)$plan['slots'],'today'=>(object)[],'week'=>(object)[]];
    if (!$plan['enabled']) return $result;

    $start = $now->setTime(0, 0)->modify('-6 days');
    $doses = indexPlanDoses($state, $now, $start);
    $week = [];
    for ($offset=0; $offset<7; $offset++) {
        $date = $start->modify("+$offset days")->format('Y-m-d');
        $schedule = dosePlanAt($state, $date);
        if (!$schedule['enabled']) continue;
        $matches = matchPlanDoses($schedule['slots'], $doses[$date] ?? []);
        foreach ($schedule['slots'] as $id => $slot) {
            $medicine = $slot['medicineId'];
            $week[$medicine] ??= ['done'=>0,'total'=>0];
            $week[$medicine]['total']++;
            $week[$medicine]['done'] += (int)isset($matches[$id]);
        }
        if ($date === $day) $result['today'] = (object)$matches;
    }
    $result['week'] = (object)$week;
    return $result;
}

function changeDosePlan(array &$state, string $action, string $id, array $input): ?int
{
    $now = dosePlanClock();
    $day = $now->format('Y-m-d');
    $plan = dosePlanAt($state, $day);
    $slots = $plan['slots'];
    reject(($id !== '' || in_array($action, ['planRemove','planMark','planUndo'], true)) && !isset($slots[$id]),
        'Приём не найден в плане.');

    if ($action === 'planMark' || $action === 'planUndo') {
        reject(!$plan['enabled'] || ($input['day'] ?? null) !== $day, 'Обновите план на сегодня и повторите.');
        $matches = matchPlanDoses($slots, indexPlanDoses($state, $now, $now->setTime(0, 0))[$day] ?? []);
        $matched = $matches[$id] ?? null;
        if ($action === 'planUndo') {
            reject($matched === null || ($input['entryId'] ?? null) !== $matched
                || ($state['entries'][$matched]['planSlot'] ?? null) !== $id, 'Приём не найден в плане.');
            unset($state['entries'][$matched]);
            return null;
        }
        if ($matched !== null) return null;
        $slot = $slots[$id];
        $medicine = $state['medicines'][$slot['medicineId']];
        reject($medicine['archived'], 'Препарат недоступен. Выберите его из справочника.');
        $entry = ['type'=>'dose','at'=>$now->format('Y-m-d\TH:i'),'timestamp'=>$now->getTimestamp(),
            'timezone'=>$now->getTimezone()->getName(),'name'=>$medicine['name'],'dose'=>$slot['dose'],'medicineId'=>$slot['medicineId'],
            'note'=>'','tags'=>[],'planSlot'=>$id];
        $entry = withPostDoseReminder($entry, null, preferences($state)['postDoseReminder'], $now->getTimestamp());
        $state['entries'][bin2hex(random_bytes(12))] = $entry;
        return $entry['followUpAt'] ?? null;
    }

    if ($action === 'planSave') {
        $slot = dosePlanSlot($input, $state['medicines']);
        reject($state['medicines'][$slot['medicineId']]['archived'], 'Препарат недоступен. Выберите его из справочника.');
        foreach ($slots as $existingId => $existing) {
            reject($existingId !== $id && $existing['medicineId'] === $slot['medicineId'] && $existing['period'] === $slot['period'],
                'Этот приём уже есть в плане.');
        }
        reject($id === '' && count($slots) >= 48, 'План приёма заполнен.');
        if ($slots === []) $plan['enabled'] = true;
        $plan['slots'][$id ?: bin2hex(random_bytes(12))] = $slot;
    } elseif ($action === 'planRemove') {
        unset($plan['slots'][$id]);
        if ($plan['slots'] === []) $plan['enabled'] = false;
    } else {
        reject($slots === [] || !is_bool($input['enabled'] ?? null), 'Добавьте приём в план.');
        $plan['enabled'] = $input['enabled'];
    }
    saveDosePlan($state, $day, $plan);
    return null;
}

function preferences(array $state): array
{
    $settings = ($state['preferences'] ?? []) + ['name'=>'Дневник давления','theme'=>'dark','accent'=>PRESSURE_DEFAULT_ACCENT,'hours'=>4,
        'reminders'=>['morning'=>['enabled'=>false,'time'=>'08:00'],'evening'=>['enabled'=>false,'time'=>'20:00']],
        'statsCards'=>array_keys(PRESSURE_STATS_CARDS),'postDoseReminder'=>['enabled'=>false,'minutes'=>null]];
    $settings['statsCards'] = upgradedStatsCards($settings['statsCards'], $settings['statsCardsVersion'] ?? 1);
    $settings['statsCardsVersion'] = PRESSURE_STATS_CARDS_VERSION;
    return $settings;
}

function upgradedStatsCards(array $cards, int $version): array
{
    if ($version < PRESSURE_STATS_CARDS_VERSION && $cards && !in_array('doseUsage', $cards, true)) {
        $cards[] = 'doseUsage';
    }
    return $cards;
}

function recordStatsCards($cards): array
{
    reject(!is_array($cards) || array_values($cards) !== $cards || count($cards) > count(PRESSURE_STATS_CARDS),
        'Проверьте список блоков статистики.');
    foreach ($cards as $card) {
        reject(!is_string($card) || !isset(PRESSURE_STATS_CARDS[$card]), 'Проверьте список блоков статистики.');
    }
    return array_values(array_intersect(array_keys(PRESSURE_STATS_CARDS), $cards));
}

function reminderSchedule(array $input): array
{
    $schedule = [];
    foreach (['morning','evening'] as $slot) {
        $rule = $input[$slot] ?? null;
        reject(!is_array($rule) || !is_bool($rule['enabled'] ?? null), 'Проверьте настройки напоминаний.');
        $time = stringField($rule, 'time', 5);
        reject(!preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D', $time), 'Укажите время утреннего и вечернего напоминаний.');
        $schedule[$slot] = ['enabled'=>$rule['enabled'],'time'=>$time];
    }
    reject($schedule['morning']['enabled'] && $schedule['evening']['enabled']
        && $schedule['morning']['time'] >= $schedule['evening']['time'], 'Утреннее напоминание должно быть раньше вечернего.');
    return $schedule;
}

function recordPostDoseReminder($input): array
{
    reject(!is_array($input) || !is_bool($input['enabled'] ?? null), 'Проверьте настройку замера после приёма.');
    $enabled = $input['enabled'];
    $minutes = $input['minutes'] ?? null;
    reject(($minutes !== null && (!is_int($minutes) || $minutes < 1 || $minutes > 480)) || ($enabled && $minutes === null),
        'Укажите интервал повторного замера от 1 до 480 минут.');
    return compact('enabled','minutes');
}

function withPostDoseReminder(array $entry, ?array $previous, array $preference, int $now): array
{
    if ($entry['type'] !== 'dose' || !$preference['enabled']) {
        return $entry;
    }
    if (($previous['type'] ?? '') === 'dose') {
        if (!isset($previous['followUpAt'])) {
            return $entry;
        }
        $due = $entry['timestamp'] + ($previous['followUpAt'] - $previous['timestamp']);
        if ($entry['timestamp'] === $previous['timestamp'] || $due > $now) {
            $entry['followUpAt'] = $due;
        }
    } else {
        $due = $entry['timestamp'] + $preference['minutes'] * 60;
        if ($due > $now) {
            $entry['followUpAt'] = $due;
        }
    }
    return $entry;
}

function pushKeyPair(): array
{
    $key = openssl_pkey_new(['private_key_type'=>OPENSSL_KEYTYPE_EC,'curve_name'=>'prime256v1']);
    $info = $key ? openssl_pkey_get_details($key) : false;
    if (!$info || !openssl_pkey_export($key, $private)) {
        throw new RuntimeException('Could not generate Web Push key');
    }
    $public = "\x04" . str_pad($info['ec']['x'], 32, "\0", STR_PAD_LEFT) . str_pad($info['ec']['y'], 32, "\0", STR_PAD_LEFT);
    return ['private'=>$private,'public'=>pushBase64($public)];
}

function pushBase64(string $bytes): string
{
    return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
}

function pushAudience(string $url): string
{
    $parts = parse_url($url);
    $host = strtolower($parts['host'] ?? '');
    $valid = in_array($host, ['fcm.googleapis.com','updates.push.services.mozilla.com','push.services.mozilla.com'], true)
        || preg_match('/^(?:[a-z0-9-]+\.)+push\.apple\.com$/D', $host)
        || preg_match('/^(?:[a-z0-9-]+\.)+notify\.windows\.com$/D', $host);
    reject(!$valid || ($parts['scheme'] ?? '') !== 'https' || ($parts['port'] ?? 443) !== 443
        || isset($parts['user']) || isset($parts['pass']) || isset($parts['fragment'])
        || !isset($parts['path']) || $parts['path'] === '/' || preg_match('/[\x00-\x20\x7f\\\\]/', $url),
        'Служба push-уведомлений этого браузера не поддерживается.');
    return 'https://' . $host;
}

function pushSignature(string $der): string
{
    // P-256 signatures have two short ASN.1 INTEGERs. JWS uses the fixed-width concatenation.
    $offset = 0;
    $read = static function (int $tag) use ($der, &$offset): string {
        if (strlen($der) < $offset+2 || ord($der[$offset]) !== $tag) {
            throw new RuntimeException('Invalid signature tag');
        }
        $length = ord($der[$offset+1]);
        $offset += 2;
        if ($length >= 128 || $length < 1 || strlen($der) < $offset+$length) {
            throw new RuntimeException('Invalid signature length');
        }
        $value = substr($der, $offset, $length);
        if ($tag === 0x02) {
            $offset += $length;
        }
        return $value;
    };
    $sequence = $read(0x30);
    if (strlen($sequence) !== strlen($der)-2) {
        throw new RuntimeException('Invalid signature sequence');
    }
    $raw = '';
    for ($i=0; $i<2; $i++) {
        $value = ltrim($read(0x02), "\0");
        if (strlen($value) > 32) {
            throw new RuntimeException('Invalid signature coordinate');
        }
        $raw .= str_pad($value, 32, "\0", STR_PAD_LEFT);
    }
    if ($offset !== strlen($der)) {
        throw new RuntimeException('Invalid signature size');
    }
    return $raw;
}

/** @return array{status: int, reason: ?string} */
function sendPush(array $device, array $keys): array
{
    $audience = pushAudience($device['endpoint']);
    $claim = ['aud'=>$audience,'exp'=>time()+3600,'sub'=>$device['subject']];
    $unsigned = pushBase64('{"typ":"JWT","alg":"ES256"}') . '.' . pushBase64(jsonText($claim));
    if (!openssl_sign($unsigned, $signature, $keys['private'], OPENSSL_ALGO_SHA256)) {
        throw new RuntimeException('Could not sign Web Push request');
    }
    $jwt = $unsigned . '.' . pushBase64(pushSignature($signature));
    $headers = ['Authorization: vapid t='.$jwt.', k='.$keys['public'], 'TTL: 900', 'Urgency: high', 'Content-Type:'];
    // Apple rejected the optional coalescing topic with BadWebPushTopic.
    if (!str_ends_with($audience, '.push.apple.com')) {
        $headers[] = 'Topic: pressure-reminder';
    }
    // The wake-up carries no journal data. The service worker supplies the notification text.
    $curl = curl_init($device['endpoint']);
    curl_setopt_array($curl, [
        CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>'',CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_FOLLOWLOCATION=>false,
        CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>8,CURLOPT_RETURNTRANSFER=>true,
        CURLOPT_HTTPHEADER=>$headers,
    ]);
    $body = curl_exec($curl);
    $status = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $reason = null;
    if ($status >= 400 && is_string($body) && strlen($body) <= 4096) {
        $response = json_decode($body, true);
        $code = $response['reason'] ?? null;
        if (is_string($code) && preg_match('/^[A-Za-z][A-Za-z0-9_-]{0,63}$/D', $code)) {
            $reason = $code;
        }
    }
    return compact('status', 'reason');
}

function pushDeviceId(array $input): string
{
    $id = stringField($input, 'device', 64);
    reject(preg_match('/^[a-f0-9]{64}$/D', $id) !== 1, 'Подписка на уведомления не найдена.');
    return $id;
}

function pushDue(array $device, array $schedule, int $now, int $lastReading): ?array
{
    $local = (new DateTimeImmutable('@'.$now))->setTimezone(new DateTimeZone($device['timezone']));
    $today = $local->format('Y-m-d');
    foreach (array_reverse($schedule, true) as $slot=>$rule) {
        if (!$rule['enabled'] || $local->format('H:i') < $rule['time']) {
            continue;
        }
        $due = $local->setTime((int)substr($rule['time'],0,2),(int)substr($rule['time'],3,2));
        $elapsed = $now-$due->getTimestamp();
        if ($elapsed<0 || $elapsed>=900 || ($device['sent'][$slot] ?? '') === $today
            || $lastReading >= $due->getTimestamp()) {
            return null;
        }
        return [$slot,$today];
    }
    return null;
}

function pushReminderDeliveries(array $state, array $device, int $now): array
{
    $lastReading = $lastFollowUp = 0;
    $settings = preferences($state);
    foreach ($state['entries'] as $entry) {
        if ($entry['type'] === 'reading' && $entry['timestamp'] <= $now) {
            $lastReading = max($lastReading, $entry['timestamp']);
        }
        $due = $entry['followUpAt'] ?? 0;
        if ($settings['postDoseReminder']['enabled'] && $entry['type'] === 'dose' && $due <= $now && $now - $due < 900) {
            $lastFollowUp = max($lastFollowUp, $due);
        }
    }
    $deliver = [];
    if ($daily = pushDue($device, $settings['reminders'], $now, $lastReading)) {
        [$slot,$day] = $daily;
        $deliver[$slot] = $day;
    }
    if ($lastFollowUp > max($lastReading, $device['sent']['postDose'] ?? 0)) {
        $deliver['postDose'] = $lastFollowUp;
    }
    return $deliver;
}

function dispatchPressurePush(string $file): void
{
    if (!function_exists('curl_init') || !function_exists('openssl_sign')) {
        throw new RuntimeException('PHP needs cURL and OpenSSL');
    }
    if (is_link($file.'.push.lock')) {
        throw new RuntimeException('Unexpected push lock symlink');
    }
    $previous = umask(0077);
    try {
        $lock = fopen($file.'.push.lock','c');
    } finally {
        umask($previous);
    }
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
        return;
    }
    try {
        $now = time();
        $devices = withJournal(static function (array &$state) use ($now): array {
            if (($state['pushWorkerAt'] ?? 0)<$now-240) {
                $state['pushWorkerAt']=$now;
            }
            return array_keys($state['pushDevices'] ?? []);
        },$file);
        foreach ($devices as $id) {
            $job = withJournal(static function (array $state) use ($id): array {
                $device = $state['pushDevices'][$id] ?? null;
                $deliveries = $device ? pushReminderDeliveries($state,$device,time()) : [];
                return $deliveries ? [$device,$state['pushKeys'],$deliveries] : [];
            },$file);
            if (!$job) {
                continue;
            }
            [$device,$keys,$deliveries] = $job;
            try {
                $status=sendPush($device,$keys)['status'];
            } catch (Throwable $error) {
                error_log('Pressure push: '.$error->getMessage());
                continue;
            }
            withJournal(static function (array &$state) use ($id,$status,$deliveries): void {
                if (!isset($state['pushDevices'][$id])) {
                    return;
                }
                if (in_array($status,[404,410],true)) {
                    unset($state['pushDevices'][$id]);
                } elseif ($status>=200 && $status<300) {
                    $state['pushDevices'][$id]['sent']=$deliveries+($state['pushDevices'][$id]['sent']??[]);
                }
            },$file);
            if ($status<200 || $status>=300) {
                error_log('Pressure push provider HTTP '.$status);
            }
        }
    } finally {
        fclose($lock);
    }
}

function handlePushAction(string $action, array $input): void
{
    if ($action === 'pushSubscribe') {
        $endpoint = stringField($input,'endpoint',2048);
        pushAudience($endpoint);
        $timezone=stringField($input,'timezone',100);
        reject(!in_array($timezone,DateTimeZone::listIdentifiers(DateTimeZone::ALL_WITH_BC),true), 'Часовой пояс устройства недоступен.');
        $host = $_SERVER['HTTP_HOST'] ?? '';
        if (!preg_match('/^[a-z0-9.-]+(?::[0-9]{1,5})?$/iD',$host)) {
            throw new JournalError('Не удалось определить адрес приложения.');
        }
        $subject='https://'.$host;
        $id=hash('sha256',$endpoint);
        withJournal(static function (array &$state) use ($id,$endpoint,$timezone,$subject): void {
            if (!signedIn($state)) throw new JournalSignInRequired();
            reject(!isset($state['pushKeys']), 'Сначала откройте настройки push-уведомлений.');
            $devices=$state['pushDevices'] ?? [];
            reject(!isset($devices[$id]) && count($devices)>=8, 'Слишком много устройств. Отключите уведомления на одном из них.');
            $state['pushDevices'][$id]=compact('endpoint','timezone','subject')+['sent'=>$devices[$id]['sent']??[],'lastTest'=>$devices[$id]['lastTest']??0];
        });
        outputJson(['device'=>$id]);
    }
    $id=pushDeviceId($input);
    $test=withJournal(static function (array &$state) use ($action,$id): array {
        if (!signedIn($state)) throw new JournalSignInRequired();
        if ($action === 'pushUnsubscribe') {
            unset($state['pushDevices'][$id]);
            return [];
        }
        $device=$state['pushDevices'][$id] ?? null;
        reject(!$device, 'Сначала включите уведомления на этом устройстве.');
        reject(time()-$device['lastTest']<30, 'Повторите проверку через 30 секунд.');
        $state['pushDevices'][$id]['lastTest']=time();
        return [$device,$state['pushKeys']];
    });
    if ($test) {
        ['status'=>$status, 'reason'=>$reason]=sendPush(...$test);
        if (in_array($status,[404,410],true)) {
            withJournal(static function (array &$state) use ($id): void {unset($state['pushDevices'][$id]);});
        }
        if ($status < 200 || $status >= 300) {
            $parameters = ['{status}'=>(string)$status];
            $message = 'Push-служба не приняла уведомление (HTTP {status}).';
            if ($reason !== null) {
                $parameters['{reason}'] = $reason;
                $message = 'Push-служба не приняла уведомление (HTTP {status}, причина: {reason}).';
            }
            throw new JournalError(pressureText($message, $parameters));
        }
    }
    outputJson(['ok'=>true]);
}

function pressureWalletRegistryPath(): ?string
{
    if (!is_file(__DIR__.'/wallet.php')) return null;
    $root=realpath(($_SERVER['DOCUMENT_ROOT'] ?? '') ?: __DIR__);
    if (!$root || $root==='/') return null;
    // Match the wallet's storage path. Its account file is written atomically outside the web root.
    $wallet=getenv('MONEY_MANAGER_DATA') ?: dirname($root).'/.money-manager-'.substr(hash('sha256',__DIR__),0,12).'/finances.json';
    if ($wallet[0]!=='/' || !str_ends_with($wallet,'.json')) return null;
    $dir=realpath($wallet.'.accounts');
    if (!$dir || $dir===$root || str_starts_with($dir,$root.'/')) return null;
    $file=$dir.'/accounts.json';
    if (is_link($file)) throw new RuntimeException('Unexpected wallet registry symlink');
    return is_file($file)?$file:null;
}

function pressureWalletRegistry(): ?array
{
    $file=pressureWalletRegistryPath();
    if (!$file) return null;
    $registry=json_decode((string)file_get_contents($file,false,null,0,35_000_001),true,512,JSON_THROW_ON_ERROR);
    if (($registry['schema']??null)!==1 || !is_string($registry['admin']??null)
        || !is_bool($registry['open']??null) || !is_array($registry['accounts']??null)) {
        throw new RuntimeException('Invalid wallet account registry');
    }
    return $registry['admin']!==''?$registry:null;
}

function pressureRegistry(callable $run)
{
    return withPressureStore(dataPath().'.accounts.json',
        static fn(): array => ['schema'=>1,'admin'=>'','registration'=>false,'users'=>[],'shares'=>[],'rate'=>[]],
        static function (array &$stored) use ($run) {
            $wallet=$stored['admin']===''?pressureWalletRegistry():null;
            if (!$wallet) {
                if (!empty($stored['walletOwner'])) throw new RuntimeException('Wallet account registry unavailable');
                return $run($stored);
            }
            $users=array_filter($wallet['accounts'],static fn(array $user): bool =>
                empty($user['deleting'])&&($wallet['open']||$user['id']===$wallet['admin']));
            $view=['admin'=>$stored['walletOwner']??'','registration'=>$wallet['open'],'users'=>$users,
                'walletAdmin'=>$wallet['admin'],'walletUsers'=>$wallet['accounts']]+$stored;
            $result=$run($view);
            // Share grants and journal ownership belong to Pressure; credentials stay in Wallet.
            foreach (['shares','rate','walletOwner'] as $key) {
                if (isset($view[$key])) $stored[$key]=$view[$key];
            }
            return $result;
        });
}

function pressureRegistryExists(): bool
{
    return is_file(dataPath().'.accounts.json') || pressureWalletRegistryPath()!==null;
}

function accountJournalPath(string $id, string $admin): string
{
    if (!preg_match('/^[a-f0-9]{24}$/D', $id)) throw new RuntimeException('Invalid account identifier');
    return $id === $admin ? dataPath() : dataPath().'.user-'.$id.'.json';
}

function dispatchAllPressurePush(): bool
{
    $paths = [dataPath()];
    if (pressureRegistryExists()) {
        $paths = pressureRegistry(static fn(array $registry): array =>
            array_merge([dataPath()],array_map(static fn(string $id): string => accountJournalPath($id, $registry['admin']),
                array_keys(array_filter($registry['users'], static fn(array $user): bool => empty($user['deleting']))))));
    }
    $ok = true;
    foreach (array_unique($paths) as $file) {
        try {
            if (is_file($file)) dispatchPressurePush($file);
        } catch (Throwable $error) {
            $ok = false;
            error_log('Pressure push: '.$error->getMessage());
        }
    }
    return $ok;
}

function pressureCronPath(): string
{
    return dataPath().'.cron.json';
}

function rotatePressureCronKey(): void
{
    $allowed = withJournal(static function (array $state): bool {
        if (!signedIn($state)) throw new JournalSignInRequired();
        $context = $GLOBALS['pressureContext'] ?? null;
        if (!$context) return empty($GLOBALS['pressureWalletMode']);
        return $context['workspace'] === '' && ($context['walletAccounts']
            ? $context['walletAdministrator'] : $context['id'] === $context['admin']);
    });
    if (!$allowed) throw new PressureAccessDenied('Только администратор может настроить cron.');

    $key = bin2hex(random_bytes(32));
    withPressureStore(pressureCronPath(), static fn(): array => ['schema'=>1],
        static function (array &$config) use ($key): void {
            $config['keyHash'] = hash('sha256', $key);
        }, 1024);
    outputJson(['key'=>$key]);
}

function runPressureHttpCron(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit;
    }
    $key = $_SERVER['HTTP_X_PRESSURE_CRON_KEY'] ?? '';
    if (!is_string($key) || !preg_match('/^[a-f0-9]{64}$/D', $key)) {
        http_response_code(403);
        exit;
    }
    try {
        $file = pressureCronPath();
        $raw = !is_link($file) && is_file($file) ? @file_get_contents($file, false, null, 0, 1024) : false;
        $hash = $raw === false ? '' : (json_decode($raw, true)['keyHash'] ?? '');
        if (!is_string($hash) || !hash_equals($hash, hash('sha256', $key))) {
            http_response_code(403);
            exit;
        }
        http_response_code(dispatchAllPressurePush() ? 204 : 503);
    } catch (Throwable $error) {
        error_log('Pressure cron: '.$error->getMessage());
        http_response_code(503);
    }
    exit;
}

function pressureProfile(array $in): array
{
    $username = strtolower(stringField($in, 'username', 40));
    $name = stringField($in, 'name', 180);
    reject(!preg_match('/^[a-z0-9][a-z0-9._-]{2,39}$/D', $username),
        'Логин должен содержать 3–40 латинских букв, цифр, точек, подчёркиваний или дефисов.');
    reject(!preg_match('/^[^\p{Cc}]{1,60}$/uD', $name), 'Укажите имя до 60 символов.');
    return compact('username','name');
}

function pressureAccountByName(array $registry, string $username): ?array
{
    foreach ($registry['users'] as $profile) {
        if ($profile['username'] === $username) return $profile;
    }
    return null;
}

function pressureAccountLogin(array $account): void
{
    session_regenerate_id(true);
    unset($_SESSION['owner']);
    $_SESSION['profile'] = [$account['id'],hash('sha256',$account['password'])];
}

function pressureAccountPassword(array $in, bool $new): string
{
    $password = $in['password'] ?? '';
    reject(!is_string($password) || $password === '' || strlen($password)>72 || str_contains($password,"\0"), 'Проверьте пароль.');
    if ($new) reject(!preg_match('/^.{10,}$/usD',$password),'Придумайте пароль из 10 или более символов.');
    return $password;
}

function pressureLimitAccountAccess(string $action, int $limit): void
{
    $key=hash('sha256',$action.'|'.($_SERVER['REMOTE_ADDR'] ?? ''));
    $allowed=pressureRegistry(static function (array &$registry) use ($key,$limit): bool {
        $now=time();
        $registry['rate']=array_filter($registry['rate'], static fn(array $row): bool => $row['until']>$now);
        $bucket=$registry['rate'][$key] ?? ['until'=>$now+600,'count'=>0];
        if ($bucket['count'] >= $limit) return false;
        $bucket['count']++;
        $registry['rate'][$key]=$bucket;
        $registry['rate']=array_slice($registry['rate'],-800,null,true);
        return true;
    });
    if (!$allowed) outputJson(['error'=>'Слишком много попыток. Попробуйте позже.'], 429);
}

function withPressureWalletRegistry(callable $run)
{
    $file=pressureWalletRegistryPath();
    if (!$file) throw new RuntimeException('Wallet account registry unavailable');
    return withPressureStore($file,static function (): never {throw new RuntimeException('Wallet account registry unavailable');},
        $run,35_000_000);
}

function consumePressureWalletRate(array &$wallet, string $action, int $limit): bool
{
    $key=hash('sha256',$action.'|'.($_SERVER['REMOTE_ADDR']??''));
    $now=time();
    $wallet['rate']=array_filter($wallet['rate'],static fn(array $row): bool=>$row['expires']>$now);
    $bucket=$wallet['rate'][$key]??['expires'=>$now+600,'attempts'=>0];
    if ($bucket['attempts']>=$limit) return false;
    $bucket['attempts']++;
    $wallet['rate'][$key]=$bucket;
    return true;
}

function authenticatePressureWalletAccount(string $action, array $in, string $username, string $password): array
{
    $register=$action==='register';
    $profile=$register?['id'=>bin2hex(random_bytes(12)),'password'=>password_hash($password,PASSWORD_DEFAULT)]+pressureProfile($in):null;
    $result=withPressureWalletRegistry(static function (array &$wallet) use ($action,$profile,$username,$register): array {
        if (($wallet['admin']??'')==='') throw new RuntimeException('Wallet accounts disabled');
        if (!consumePressureWalletRate($wallet,$action,$register?8:20)) return ['limited'=>true];
        $account=pressureAccountByName(['users'=>$wallet['accounts']],$username);
        if ($profile) {
            if (!$wallet['open']) return ['error'=>'Регистрация закрыта.'];
            if ($account) return ['error'=>'Этот логин уже занят.'];
            $wallet['accounts'][$profile['id']]=$profile;
            return ['account'=>$profile];
        }
        return ['account'=>$account&&empty($account['deleting'])&&($wallet['open']||$account['id']===$wallet['admin'])?$account:null];
    });
    if (!empty($result['limited'])) outputJson(['error'=>'Слишком много попыток. Попробуйте позже.'],429);
    if (isset($result['error'])) throw new JournalError($result['error']);
    $account=$result['account'];
    if (!$register) {
        $valid=password_verify($password,$account['password']??'$2y$10$KbQiBb49KN8YeKA3wW5HbeFzIehFs2xaSyypSm2/IaqZXUQ.8ha4e');
        reject(!$account||!$valid,'Неверный логин или пароль.');
    }
    return $account;
}

function authenticatePressureAccount(string $action, array $in, bool $walletAccounts = false): void
{
    $register=$action==='register';
    $remember=pressureRememberChoice($in);
    if (!$walletAccounts) pressureLimitAccountAccess($action,$register?8:24);
    $password=pressureAccountPassword($in,$register);
    $username=strtolower(stringField($in,'username',40));
    if ($walletAccounts) {
        $account=authenticatePressureWalletAccount($action,$in,$username,$password);
    } elseif ($register) {
        $account=['id'=>bin2hex(random_bytes(12)),'password'=>password_hash($password,PASSWORD_DEFAULT)]+pressureProfile($in);
        pressureRegistry(static function (array &$registry) use ($account): void {
            reject($registry['admin']==='' || !$registry['registration'],'Регистрация закрыта.');
            reject(pressureAccountByName($registry,$account['username'])!==null,'Этот логин уже занят.');
            $registry['users'][$account['id']]=$account;
        });
    } else {
        $account=pressureRegistry(static fn(array $registry): ?array => pressureAccountByName($registry,$username));
        $valid=password_verify($password,$account['password']??'$2y$10$KbQiBb49KN8YeKA3wW5HbeFzIehFs2xaSyypSm2/IaqZXUQ.8ha4e');
        reject(!$account||!$valid||!empty($account['deleting']),'Неверный логин или пароль.');
    }
    pressureAccountLogin($account);
    applyPressureRememberChoice($account['id'], $account['password'], $remember);
    outputJson(['ok'=>true]);
}

function enablePressureAccounts(array $input): void
{
    $hash=withJournal(static function (array $state): string {
        if (!signedIn($state)) throw new JournalSignInRequired();
        return $state['password'];
    });
    $profile=['id'=>bin2hex(random_bytes(12)),'password'=>$hash]+pressureProfile($input);
    $open=$input['open']??false;
    reject(!is_bool($open),'Проверьте настройку регистрации.');
    pressureRegistry(static function (array &$registry) use ($profile,$open): void {
        reject(isset($registry['walletAdmin']),'Войдите с аккаунтом MyWorld.');
        reject($registry['admin']!=='','Режим аккаунтов уже включён. Обновите страницу.');
        $registry['admin']=$profile['id'];
        $registry['users'][$profile['id']]=$profile;
        $registry['registration']=$open;
    });
    pressureAccountLogin($profile);
    applyPressureRememberChoice($profile['id'], $hash, pressureRememberDefault());
    outputJson(['ok'=>true]);
}

function pressureAccountSession(array $registry): ?array
{
    [$id,$proof]=$_SESSION['profile'] ?? ['',''];
    $user=$registry['users'][$id] ?? null;
    if ($user && empty($user['deleting']) && hash_equals(hash('sha256',$user['password']),$proof)) return $user;
    $subject=pressureRememberedDevice()['subject'] ?? '';
    $user=$registry['users'][$subject] ?? null;
    return $user && empty($user['deleting']) && pressureRemembers($subject, $user['password']) ? $user : null;
}

function pressureAccountContext(array $registry, array $profile, string $workspace): array
{
    $share=$workspace!==''?($registry['shares'][$workspace]??null):null;
    if ($workspace!=='' && (!$share || $share['member']!==$profile['id'] || !isset($registry['users'][$share['owner']])
        || !empty($registry['users'][$share['owner']]['deleting']))) {
        throw new PressureAccessDenied('Общий доступ к дневнику недоступен.','workspace_unavailable');
    }
    $owner=$share['owner']??$profile['id'];
    return ['id'=>$profile['id'],'profile'=>$profile,'admin'=>$registry['admin'],'owner'=>$owner,'workspace'=>$workspace,
        'canEdit'=>$share['canEdit']??true,'file'=>accountJournalPath($owner,$registry['admin']),
        'walletAccounts'=>isset($registry['walletAdmin']),'walletAdministrator'=>($registry['walletAdmin']??null)===$profile['id']];
}

function assertPressureAccess(array $context): void
{
    pressureRegistry(static function (array $registry) use ($context): void {
        $profile=pressureAccountSession($registry);
        if (!$profile || $profile['id']!==$context['id']) throw new JournalSignInRequired();
        $fresh=pressureAccountContext($registry,$profile,$context['workspace']);
        if ($fresh['file']!==$context['file'] || $fresh['canEdit']!==$context['canEdit']) {
            throw new PressureAccessDenied('Права доступа изменились. Обновите дневник.','workspace_unavailable');
        }
    });
}

function pressureAccountInfo(array $context): array
{
    return pressureRegistry(static function (array $registry) use ($context): array {
        $profile=pressureAccountSession($registry);
        if (!$profile || $profile['id']!==$context['id']) throw new JournalSignInRequired();
        $fresh=pressureAccountContext($registry,$profile,$context['workspace']);
        $shares=$shared=[];
        foreach ($registry['shares'] as $id=>$item) {
            if ($item['member']===$profile['id'] && isset($registry['users'][$item['owner']])) {
                $shared[]=['id'=>$id,'label'=>$item['label'],'name'=>$registry['users'][$item['owner']]['name'],'canEdit'=>$item['canEdit']];
            }
            if ($item['owner']===$profile['id'] && $fresh['workspace']==='') {
                $shares[]=['id'=>$id,'label'=>$item['label'],'member'=>$registry['users'][$item['member']]['name']??'','canEdit'=>$item['canEdit']];
            }
        }
        $administrator=$registry['walletAdmin']??$registry['admin'];
        $admin=$fresh['workspace']===''&&$administrator===$profile['id'];
        $accounts=$admin?array_map(static fn(array $user): array =>[
            'id'=>$user['id'],'name'=>$user['name'],'username'=>$user['username'],'deleting'=>!empty($user['deleting']),
            'admin'=>$user['id']===$administrator],array_values($registry['walletUsers']??$registry['users'])):[];
        return ['accounts'=>true,'registrationOpen'=>$registry['registration'],'account'=>[
            'id'=>$profile['id'],'name'=>$profile['name'],'username'=>$profile['username']],
            'workspace'=>$fresh['workspace'],'canEdit'=>$fresh['canEdit'],'ownerName'=>$registry['users'][$fresh['owner']]['name'],
            'shared'=>$shared,'shares'=>$shares,'walletAccounts'=>$fresh['walletAccounts'],
            'canLinkLegacy'=>$fresh['workspace']===''&&($registry['walletAdmin']??null)===$profile['id']&&$registry['admin']===''&&is_file(dataPath()),
            'administration'=>$admin
              ?['open'=>$registry['registration'],'count'=>count($accounts),'users'=>$accounts]:null];
    });
}

function pressureCurrentPassword(array $input, string $hash): void
{
    $current=$input['current']??'';
    reject(!is_string($current)||strlen($current)>72||str_contains($current,"\0")||!password_verify($current,$hash),
        'Текущий пароль неверен.');
}

function currentPressureWalletProfile(array $wallet, array $profile): array
{
    $id=$profile['id'];
    $current=$wallet['accounts'][$id]??null;
    if (!$current||!empty($current['deleting'])||(!$wallet['open']&&$wallet['admin']!==$id)||$current['password']!==$profile['password']) {
        throw new JournalSignInRequired();
    }
    return $current;
}

function pressureDisplayName(array $input): string
{
    $name=stringField($input,'displayName',256);
    reject(!preg_match('/^[^\p{Cc}]{1,64}$/uD',$name),'Укажите имя до 64 символов.');
    return $name;
}

function renamePressureProfile(array $input, array $context): never
{
    if ($context['workspace']!=='') throw new PressureAccessDenied('Откройте настройки своего дневника.');
    $name=pressureDisplayName($input);
    if ($context['walletAccounts']) {
        withPressureWalletRegistry(static function (array &$wallet) use ($context,$name): void {
            $current=currentPressureWalletProfile($wallet,$context['profile']);
            $wallet['accounts'][$current['id']]['name']=$name;
        });
    } else {
        pressureRegistry(static function (array &$registry) use ($context,$name): void {
            $profile=pressureAccountSession($registry);
            if (!$profile||$profile['id']!==$context['id']) throw new JournalSignInRequired();
            $registry['users'][$profile['id']]['name']=$name;
        });
    }
    outputJson(['ok'=>true]);
}

function changePressureWalletPassword(array $input, array $context, bool $self): never
{
    if (!$self&&!$context['walletAdministrator']) throw new PressureAccessDenied('Требуется доступ администратора MyWorld.');
    $password=pressureAccountPassword($input,true);
    reject(($input['confirmation']??null)!==$password,'Пароли не совпадают.');
    $allowed=withPressureWalletRegistry(static fn(array &$wallet): bool => consumePressureWalletRate($wallet,'change-password',15));
    if (!$allowed) outputJson(['error'=>'Слишком много попыток. Попробуйте позже.'],429);
    $profile=$context['profile'];
    pressureCurrentPassword($input,$profile['password']);
    $target=$self?$profile['id']:stringField($input,'id',24);
    $hash=password_hash($password,PASSWORD_DEFAULT);
    $updated=withPressureWalletRegistry(static function (array &$wallet) use ($profile,$self,$target,$hash): array {
        $current=currentPressureWalletProfile($wallet,$profile);
        if (!$self&&$wallet['admin']!==$current['id']) throw new PressureAccessDenied('Требуется доступ администратора MyWorld.');
        reject((!$self&&$target===$current['id'])||!isset($wallet['accounts'][$target])||!empty($wallet['accounts'][$target]['deleting']),
            'Выберите аккаунт пользователя для смены пароля.');
        // Both applications bind existing sessions to the previous password hash.
        $wallet['accounts'][$target]['password']=$hash;
        return $wallet['accounts'][$target];
    });
    if ($self) {
        pressureAccountLogin($updated);
        clearPressureRememberAfterPasswordChange();
    }
    outputJson(['ok'=>true]);
}

function pressureManageAccount(string $action, array $input, array $context): void
{
    if ($context['workspace']!=='') throw new PressureAccessDenied('Откройте настройки своего дневника.');
    if ($context['walletAccounts']) {
        if ($action==='accountReset'||$action==='changePassword') changePressureWalletPassword($input,$context,$action==='changePassword');
        throw new PressureAccessDenied('Управляйте аккаунтом в MyWorld Money.');
    }
    pressureLimitAccountAccess('manage',15);
    $delete=$action==='accountDelete';
    $self=$action==='changePassword';
    $new=$delete?'':pressureAccountPassword($input,true);
    if (!$delete) reject(($input['confirmation']??null)!==$new,'Пароли не совпадают.');
    $actor=pressureRegistry(static function (array &$registry) use ($input,$context,$delete,$self,$new): array {
        $actor=pressureAccountSession($registry);
        if (!$actor || $actor['id']!==$context['id']) throw new JournalSignInRequired();
        if (!$self && $registry['admin']!==$actor['id']) throw new PressureAccessDenied('Требуется доступ администратора.');
        pressureCurrentPassword($input,$actor['password']);
        $target=$self?$actor['id']:stringField($input,'id',24);
        reject(!isset($registry['users'][$target]) || (!$self && $target===$registry['admin'])
            || (!$delete && !empty($registry['users'][$target]['deleting'])),'Аккаунт недоступен.');
        if ($delete) {
            reject(($input['confirmed']??false)!==true,'Подтвердите удаление аккаунта и его дневника.');
            $registry['users'][$target]['deleting']=true;
            $registry['shares']=array_filter($registry['shares'],static fn(array $share): bool=>$share['member']!==$target&&$share['owner']!==$target);
            return ['target'=>$target,'file'=>accountJournalPath($target,$registry['admin'])];
        }
        $registry['users'][$target]['password']=password_hash($new,PASSWORD_DEFAULT);
        return $registry['users'][$target];
    });
    if ($delete) {
        $file=$actor['file'];
        if (is_link($file)||is_link($file.'.lock')) throw new RuntimeException('Unexpected account storage symlink');
        $mask=umask(0077);
        try { $lock=fopen($file.'.lock','c'); }
        finally { umask($mask); }
        if (!$lock || !flock($lock,LOCK_EX)) throw new RuntimeException('Could not lock account data');
        try {
            if (is_file($file) && !unlink($file)) throw new RuntimeException('Could not remove account data');
        } finally { fclose($lock); }
        pressureRegistry(static function (array &$registry) use ($actor): void {unset($registry['users'][$actor['target']]);});
    } elseif ($self) {
        pressureAccountLogin($actor);
        clearPressureRememberAfterPasswordChange();
    }
    outputJson(['ok'=>true]);
}

function clearPressureRememberAfterPasswordChange(): void
{
    try { forgetPressureDevice(); }
    catch (Throwable $error) {
        // The new password hash has already invalidated every old token.
        error_log('Pressure remembered sign-in: '.$error->getMessage());
    }
}

function linkLegacyPressureJournal(array $input, array $context): void
{
    if (!$context['walletAdministrator'] || $context['workspace']!=='') {
        throw new PressureAccessDenied('Настройка доступна администратору MyWorld.');
    }
    pressureLimitAccountAccess('link-journal',8);
    $legacyFile=dataPath();
    if ($context['file']===$legacyFile) throw new JournalError('Этот дневник уже связан с аккаунтом MyWorld.');
    withJournal(static function (array $legacy) use ($input,$context): void {
        reject($legacy['password']==='','Старый дневник недоступен.');
        pressureCurrentPassword($input,$legacy['password']);
        withJournal(static function (array $current) use ($context): void {
            reject(!empty($current['entries'])||!empty($current['medicines'])||!empty($current['preferences'])||!empty($current['pushDevices']),
                'В новом дневнике уже есть данные. Привязка доступна только для пустого дневника.');
            pressureRegistry(static function (array &$registry) use ($context): void {
                $actor=pressureAccountSession($registry);
                if (!$actor || $actor['id']!==$context['id']) throw new JournalSignInRequired();
                if (($registry['walletAdmin']??null)!==$actor['id']) throw new PressureAccessDenied('Настройка доступна администратору MyWorld.');
                reject($registry['admin']!=='','Старый дневник уже связан с аккаунтом.');
                $registry['walletOwner']=$actor['id'];
            });
        },$context['file']);
    },$legacyFile);
    outputJson(['ok'=>true]);
}

function pressureSharingAction(string $action, array $input, array $context): void
{
    $result=pressureRegistry(static function (array &$registry) use ($action,$input,$context): array {
        $actor=pressureAccountSession($registry);
        if (!$actor || $actor['id']!==$context['id']) throw new JournalSignInRequired();
        $id=$actor['id'];
        if ($action==='leaveShare') {
            $grant=$context['workspace'];
            reject(($registry['shares'][$grant]['member']??null)!==$id,'Общий доступ недоступен.');
            unset($registry['shares'][$grant]);
            return ['ok'=>true];
        }
        if ($context['workspace']!=='') throw new PressureAccessDenied('Откройте свой дневник, чтобы управлять доступом.');
        if ($action==='accountSettings') {
            if ($context['walletAccounts']) throw new PressureAccessDenied('Управляйте аккаунтами в MyWorld Money.');
            if ($registry['admin']!==$id) throw new PressureAccessDenied('Настройка доступна администратору.');
            reject(!is_bool($input['open']??null),'Проверьте настройки регистрации.');
            $registry['registration']=$input['open'];
            return ['ok'=>true];
        }
        if ($action==='joinShare') {
            $token=stringField($input,'token',80);
            reject(!preg_match('/^[a-f0-9]{64}$/D',$token),'Некорректная ссылка приглашения.');
            $hash=hash('sha256',$token);
            foreach ($registry['shares'] as $grant=>&$share) {
                if ($share['hash']!=='' && hash_equals($share['hash'],$hash)) {
                    reject($share['owner']===$id,'Это ссылка на ваш дневник.');
                    $share['member']=$id;
                    $share['hash']='';
                    return ['workspace'=>$grant];
                }
            }
            unset($share);
            throw new JournalError('Ссылка отозвана или уже использована.');
        }
        if ($action==='shareCreate') {
            $label=stringField($input,'label',180);
            reject(!preg_match('/^[^\p{Cc}]{1,60}$/uD',$label),'Укажите понятное название приглашения.');
            reject(!is_bool($input['canEdit']??null),'Выберите уровень доступа.');
            $token=bin2hex(random_bytes(32));
            $registry['shares'][bin2hex(random_bytes(12))]=['owner'=>$id,'member'=>'','hash'=>hash('sha256',$token),
                'label'=>$label,'canEdit'=>$input['canEdit']];
            return ['token'=>$token];
        }
        $grant=stringField($input,'id',32);
        reject(($registry['shares'][$grant]['owner']??null)!==$id,'Приглашение не найдено.');
        if ($action==='shareRevoke') unset($registry['shares'][$grant]);
        else {
            reject(!is_bool($input['canEdit']??null),'Выберите уровень доступа.');
            $registry['shares'][$grant]['canEdit']=$input['canEdit'];
        }
        return ['ok'=>true];
    });
    outputJson($result);
}

function publicJournal(array $state, bool $initializeRemember = false): array
{
    $signed = signedIn($state);
    $context = $GLOBALS['pressureContext'] ?? null;
    $actor = $context['profile'] ?? ['id'=>'owner','password'=>$state['password']];
    $settings=preferences($signed?$state:[]);
    if ($settings['name']==='Дневник давления') $settings['name']=pressureText('Дневник давления');
    if ($signed && $initializeRemember && empty($_SESSION['rememberConfigured']) && !isset($_COOKIE[pressureRememberCookie()])) {
        applyPressureRememberChoice($actor['id'], $actor['password'], true);
    }
    return ($context ? pressureAccountInfo($context) : ['accounts'=>false,'registrationOpen'=>false,'workspace'=>'','canEdit'=>$signed,
        'walletAccounts'=>!empty($GLOBALS['pressureWalletMode']),'legacyAvailable'=>$state['password']!=='',
        'profileName'=>$signed?($state['profileName']??''):'']) + ['setup'=>!$context && $state['password']==='', 'signedIn'=>$signed,
        'remembered'=>$signed && pressureRemembers($actor['id'], $actor['password']), 'rememberDefault'=>pressureRememberDefault(),
        'version'=>$signed ? ($state['version'] ?? 0) : 0,
        'preferences'=>$settings,
        'medicines'=>$signed ? (object)$state['medicines'] : (object)[],
        'entries'=>$signed ? (object)$state['entries'] : (object)[],
        'dosePlan'=>$signed && empty($context['workspace']) ? dosePlanSummary($state) : null];
}

function recordPreferences(array $in): array
{
    $name = stringField($in, 'name', 180) ?: 'Дневник давления';
    if ($name===pressureText('Дневник давления')) $name='Дневник давления';
    reject(!preg_match('/^[^\p{Cc}]{1,60}$/uD', $name), 'Название должно помещаться в одну строку (до 60 символов).');
    $theme = stringField($in, 'theme', 12);
    $accent = stringField($in, 'accent', 12);
    $hours = (int)stringField($in, 'hours', 4);
    reject(!in_array($theme, ['dark','light','auto'], true) || !in_array($accent, PRESSURE_ACCENTS, true)
        || !in_array($hours, [1,2,4,8], true), 'Проверьте настройки.');
    return compact('name','theme','accent','hours');
}

if (isset($_GET['source'])) {
    header('Content-Type: text/plain; charset=UTF-8');
    header('Content-Disposition: attachment; filename="pressure.php"');
    readfile(__FILE__);
    exit;
}

if (isset($_GET['api'])) {
    try {
        $api = $_GET['api'];
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method === 'GET' && $api === 'state') {
            header('X-Pressure-Build: '.pressureBuild());
        }
        $in = [];
        if ($method==='POST' && $api==='change') {
            if (!hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) {
                outputJson(['error'=>'Сессия устарела. Обновите страницу.'], 403);
            }
            $raw=file_get_contents('php://input',false,null,0,12_000_001);
            reject(strlen((string)$raw)>12_000_000,'Файл слишком большой.');
            $in=json_decode((string)$raw,true,32,JSON_THROW_ON_ERROR);
            reject(!is_array($in),'Некорректная запись.');
        }
        $action=$in['action'] ?? '';
        if ($action==='enableAccounts') enablePressureAccounts($in);
        if (pressureRegistryExists()) {
            [$enabled,$registration,$account,$walletAccounts,$legacyLinked]=pressureRegistry(static fn(array $registry): array =>
                [$registry['admin']!==''||isset($registry['walletAdmin']),$registry['registration'],pressureAccountSession($registry),
                    isset($registry['walletAdmin']),!empty($registry['walletOwner'])]);
            if ($enabled) {
                $GLOBALS['pressureWalletMode']=$walletAccounts;
                [$legacyAvailable,$legacySignedIn]=$walletAccounts&&!$legacyLinked&&(!$account||$action==='login')
                    ?withJournal(static fn(array $state): array=>[$state['password']!=='',signedIn($state)]) : [false,false];
                $legacyLogin=$legacyAvailable&&$action==='login'&&stringField($in,'username',40)==='';
                if (in_array($action,['login','register'],true) && !$legacyLogin) authenticatePressureAccount($action,$in,$walletAccounts);
                if (!$account && !$legacySignedIn && !$legacyLogin) {
                    if ($method==='GET' && $api==='state') {
                        header('X-Pressure-CSRF: '.$_SESSION['csrf']);
                        outputJson(['accounts'=>true,'registrationOpen'=>$registration,'setup'=>false,'signedIn'=>false,
                            'walletAccounts'=>$walletAccounts,'legacyAvailable'=>$legacyAvailable,
                            'rememberDefault'=>pressureRememberDefault(),'version'=>0,'preferences'=>preferences([])]);
                    }
                    throw new JournalSignInRequired();
                }
                if ($account && !$legacyLogin) {
                    if ($method==='POST' && ($in['accountKey']??null)!==$account['id']) {
                        outputJson(['error'=>'Аккаунт изменился. Обновите страницу.'],409);
                    }
                    $workspace=stringField($_GET,'workspace',24);
                    $context=pressureRegistry(static fn(array $registry): array => pressureAccountContext($registry,$account,$workspace));
                    $GLOBALS['pressureContext']=$context;
                    if ($action==='linkLegacy') linkLegacyPressureJournal($in,$context);
                    if ($action==='profileName') renamePressureProfile($in,$context);
                    if (in_array($action,['changePassword','accountReset','accountDelete'],true)) {
                        pressureManageAccount($action,$in,$context);
                    }
                    if (in_array($action,['accountSettings','shareCreate','shareRevoke','shareUpdate','joinShare','leaveShare'],true)) {
                        pressureSharingAction($action,$in,$context);
                    }
                    if ($workspace!=='' && ($method==='GET' ? $api!=='state'
                        : $action!=='logout' && (!$context['canEdit'] || !in_array($action,['save','delete'],true)))) {
                        throw new PressureAccessDenied('Это действие доступно владельцу дневника.');
                    }
                } elseif (!$legacyLogin && (($in['accountKey']??null)!==null || stringField($_GET,'workspace',24)!=='')) {
                    throw new JournalSignInRequired();
                }
            }
        }
        if ($method === 'GET' && $api === 'state') {
            header('X-Pressure-CSRF: ' . $_SESSION['csrf']);
            outputJson(withJournal(static fn(array $state): array => publicJournal($state, true)));
        }
        if ($method === 'GET' && $api === 'push') {
            outputJson(withJournal(static function (array &$state): array {
                if (!signedIn($state)) throw new JournalSignInRequired();
                $available=function_exists('curl_init') && function_exists('openssl_sign');
                if ($available) $state['pushKeys'] ??= pushKeyPair();
                return ['key'=>$state['pushKeys']['public'] ?? null,
                    'devices'=>array_keys($state['pushDevices'] ?? []),
                    'workerActive'=>($state['pushWorkerAt'] ?? 0)>time()-600];
            }));
        }
        if ($method === 'GET' && $api === 'backup') {
            $backup = withJournal(static function (array $state): array {
                if (!signedIn($state)) {
                    throw new JournalSignInRequired();
                }
                return ['format'=>'pressure-journal','schema'=>1,'entries'=>(object)$state['entries'],
                    'medicines'=>(object)$state['medicines'],'preferences'=>preferences($state),'dosePlan'=>$state['dosePlan'] ?? []];
            });
            header('Content-Disposition: attachment; filename="pressure-'.date('Y-m-d').'.json"');
            outputJson($backup);
        }
        if ($method === 'GET' && $api === 'csv') {
            $entries = withJournal(static function (array $state): array {
                if (!signedIn($state)) {
                    throw new JournalSignInRequired();
                }
                return $state['entries'];
            });
            uasort($entries, static fn(array $a, array $b): int => $a['timestamp'] <=> $b['timestamp']);
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="pressure-'.date('Y-m-d').'.csv"');
            $stream = fopen('php://output', 'w');
            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, array_map('pressureText',['Дата и время записи','Тип','Верхнее','Нижнее','Пульс','Препарат','Доза','Метки','Заметка','Часовой пояс','Время UTC']), ';', '"', '');
            foreach ($entries as $entry) {
                $row = [$entry['at'],pressureText($entry['type']==='reading'?'Измерение':'Приём'),$entry['systolic']??'',$entry['diastolic']??'',
                    $entry['pulse']??'',$entry['name']??'',$entry['dose']??'',implode(', ', $entry['tags']??[]),$entry['note'],
                    $entry['timezone']??'Europe/Riga',gmdate('Y-m-d H:i:s', $entry['timestamp'])];
                fputcsv($stream, array_map('csvCell', $row), ';', '"', '');
            }
            exit;
        }
        if ($method === 'GET' && $api === 'print') {
            $entries = withJournal(static function (array $state): array {
                if (!signedIn($state)) throw new JournalSignInRequired();
                return $state['entries'];
            });
            printPressureReport($entries, stringField($_GET, 'from', 10), stringField($_GET, 'to', 10));
        }
        if ($method !== 'POST' || $api !== 'change') {
            outputJson(['error'=>'Действие недоступно.'], 405);
        }
        if ($action === 'login') {
            $remember=pressureRememberChoice($in);
            $password = $in['password'] ?? '';
            reject(!is_string($password) || strlen($password) < 1 || strlen($password) > 72 || str_contains($password, "\0"), 'Проверьте пароль.');
            $hash = withJournal(static function (array &$state) use ($password): ?string {
                if ($state['password'] === '') {
                    reject(!preg_match('/^.{10,}$/usD', $password), 'Придумайте пароль из 10 или более символов.');
                    return $state['password'] = password_hash($password, PASSWORD_DEFAULT);
                }
                $now = time();
                $key = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
                $state['attempts'] = array_filter($state['attempts'], static fn(array $entry): bool => $entry['until'] > $now);
                $attempt = $state['attempts'][$key] ?? ['until'=>$now+600,'count'=>0];
                if ($attempt['count'] >= 8) {
                    return null;
                }
                if (!password_verify($password, $state['password'])) {
                    $attempt['count']++;
                    $state['attempts'][$key] = $attempt;
                    $state['attempts'] = array_slice($state['attempts'], -500, null, true);
                    return null;
                }
                unset($state['attempts'][$key]);
                return $state['password'];
            });
            reject($hash === null, 'Неверный пароль или слишком много попыток. Попробуйте позже.');
            pressureOwnerLogin($hash);
            applyPressureRememberChoice('owner', $hash, $remember);
            outputJson(['ok'=>true]);
        }
        if (in_array($action, ['pushSubscribe','pushUnsubscribe','pushTest'], true)) {
            handlePushAction($action, $in);
        }
        if ($action === 'cronKeyRotate') rotatePressureCronKey();
        if ($action === 'changePassword') {
            $password=pressureAccountPassword($in,true);
            reject(($in['confirmation']??null)!==$password,'Пароли не совпадают.');
            $hash=withJournal(static function (array &$state) use ($in,$password): string {
                if (!signedIn($state)) throw new JournalSignInRequired();
                pressureCurrentPassword($in,$state['password']);
                $state['attempts']=[];
                return $state['password']=password_hash($password,PASSWORD_DEFAULT);
            });
            pressureOwnerLogin($hash);
            clearPressureRememberAfterPasswordChange();
            outputJson(['ok'=>true]);
        }
        if ($action === 'logout') {
            forgetPressureDevice();
            unset($_SESSION['owner'],$_SESSION['profile']);
            session_regenerate_id(true);
            outputJson(['ok'=>true]);
        }
        if ($action === 'rememberDevice') {
            $enabled=$in['enabled'] ?? null;
            reject(!is_bool($enabled), 'Проверьте настройку автовхода.');
            $hash=withJournal(static function (array $state): string {
                if (!signedIn($state)) throw new JournalSignInRequired();
                return $state['password'];
            });
            $profile=$context['profile'] ?? null;
            $hash=$profile['password'] ?? $hash;
            if ($enabled) rememberPressureDevice($profile['id'] ?? 'owner', $hash);
            else {
                forgetPressureDevice(true);
                if ($profile) pressureAccountLogin($profile);
                else pressureOwnerLogin($hash);
            }
            outputJson(['ok'=>true]);
        }
        $result = withJournal(static function (array &$state) use ($action, $in): array {
            if (!signedIn($state)) {
                throw new JournalSignInRequired();
            }
            if (isset($in['version']) && $in['version'] !== ($state['version'] ?? 0)) {
                throw new JournalError('Журнал изменился в другом окне. Обновите страницу и повторите.');
            }
            $id = stringField($in, 'id', 32);
            $savedFollowUpAt = null;
            if (in_array($action, ['save','delete'], true)) {
                reject($id !== '' && !preg_match('/^[a-f0-9]{24}$/D', $id), 'Запись не найдена.');
                reject($id !== '' && !isset($state['entries'][$id]), 'Запись уже удалена.');
            }
            if (in_array($action, ['planSave','planRemove','planToggle','planMark','planUndo'], true)) {
                $savedFollowUpAt = changeDosePlan($state, $action, $id, $in);
            } elseif ($action === 'save') {
                $previous = $state['entries'][$id] ?? null;
                $medicineId = stringField($in, 'medicineId', 32);
                checkMedicineId($medicineId);
                if ($medicineId !== '' && ($in['type'] ?? '') === 'dose') {
                    $medicine = $state['medicines'][$medicineId] ?? null;
                    $linked = ($previous['medicineId'] ?? '') === $medicineId;
                    reject(!$medicine || ($medicine['archived'] && !$linked), 'Препарат недоступен. Выберите его из справочника.');
                    if (!$linked) {
                        $in['name'] = $medicine['name'];
                    }
                }
                $entry = entryRecord($in);
                if ($entry['type'] === 'dose' && $medicineId !== ''
                    && (($previous['medicineId'] ?? '') !== $medicineId || $entry['name'] === $previous['name'])) {
                    $entry['medicineId'] = $medicineId;
                }
                if ($previous && $previous['timestamp'] === $entry['timestamp']) {
                    $entry['at'] = $previous['at'];
                    $entry['timezone'] = $previous['timezone'] ?? 'Europe/Riga';
                    if (isset($previous['planSlot']) && isset($entry['medicineId']) && $entry['medicineId'] === $previous['medicineId']) {
                        $entry['planSlot'] = $previous['planSlot'];
                    }
                }
                $entry = withPostDoseReminder($entry,$previous,preferences($state)['postDoseReminder'],time());
                $state['entries'][$id ?: bin2hex(random_bytes(12))] = $entry;
                if ($id === '') {
                    $savedFollowUpAt = $entry['followUpAt'] ?? null;
                }
            } elseif ($action === 'delete' && $id !== '') {
                unset($state['entries'][$id]);
            } elseif ($action === 'dismissPostDose') {
                reject(!isset($state['entries'][$id]['followUpAt']), 'Это напоминание уже закрыто.');
                unset($state['entries'][$id]['followUpAt']);
            } elseif ($action === 'medicine') {
                checkMedicineId($id);
                reject($id !== '' && !isset($state['medicines'][$id]), 'Препарат не найден.');
                $medicine = medicineRecord($in, $state['medicines'][$id]['archived'] ?? false);
                foreach ($state['medicines'] as $otherId => $other) {
                    reject($otherId !== $id && strcasecmp($other['name'], $medicine['name']) === 0, 'Это название уже есть в справочнике. Проверьте также архив.');
                }
                $id = $id ?: bin2hex(random_bytes(12));
                $state['medicines'][$id] = $medicine;
            } elseif ($action === 'archiveMedicine') {
                checkMedicineId($id);
                reject(!isset($state['medicines'][$id]), 'Препарат не найден.');
                $state['medicines'][$id]['archived'] = !$state['medicines'][$id]['archived'];
                if ($state['medicines'][$id]['archived']) {
                    $day = dosePlanClock()->format('Y-m-d');
                    $plan = dosePlanAt($state, $day);
                    $remaining = array_filter($plan['slots'], static fn(array $slot): bool => $slot['medicineId'] !== $id);
                    if ($remaining !== $plan['slots']) {
                        saveDosePlan($state, $day, ['enabled'=>$plan['enabled'] && $remaining !== [],'slots'=>$remaining]);
                    }
                }
            } elseif ($action === 'profileName') {
                $state['profileName']=pressureDisplayName($in);
            } elseif ($action === 'preferences') {
                $state['preferences'] = recordPreferences($in) + preferences($state);
            } elseif ($action === 'statsPreferences') {
                $state['preferences'] = ['statsCards'=>recordStatsCards($in['statsCards'] ?? null),
                    'statsCardsVersion'=>PRESSURE_STATS_CARDS_VERSION] + preferences($state);
            } elseif ($action === 'reminders') {
                $state['preferences'] = ['reminders'=>reminderSchedule($in)] + preferences($state);
                if (array_key_exists('postDoseReminder',$in)) {
                    $postDose = recordPostDoseReminder($in['postDoseReminder']);
                    $state['preferences']['postDoseReminder'] = $postDose;
                    if (!$postDose['enabled']) {
                        foreach ($state['entries'] as &$entry) {
                            unset($entry['followUpAt']);
                        }
                        unset($entry);
                    }
                }
            } elseif ($action === 'restore') {
                $backup = $in['backup'] ?? null;
                reject(!is_array($backup) || ($backup['format'] ?? '') !== 'pressure-journal' || ($backup['schema'] ?? 0) !== 1
                    || !is_array($backup['entries'] ?? null) || !is_array($backup['preferences'] ?? null), 'Выберите JSON-копию дневника давления.');
                $entries = [];
                foreach ($backup['entries'] as $entryId => $entry) {
                    reject(!is_string($entryId) || !preg_match('/^[a-f0-9]{24}$/D', $entryId) || !is_array($entry)
                        || !is_array($entry['tags'] ?? []), 'В копии есть некорректная запись.');
                    foreach ($entry['tags'] ?? [] as $tag) {
                        reject(!is_string($tag), 'В копии есть некорректная метка.');
                    }
                    $entry['tags'] = implode(',', $entry['tags'] ?? []);
                    foreach (['systolic','diastolic','pulse'] as $key) {
                        if (is_int($entry[$key] ?? null)) {
                            $entry[$key] = (string)$entry[$key];
                        }
                    }
                    $record = entryRecord($entry);
                    if (isset($entry['medicineId']) && $record['type'] === 'dose') {
                        $medicineId = stringField($entry, 'medicineId', 32);
                        checkMedicineId($medicineId);
                        if ($medicineId !== '') {
                            $record['medicineId'] = $medicineId;
                        }
                    }
                    if (isset($entry['planSlot'], $record['medicineId'])) {
                        $planSlot = stringField($entry, 'planSlot', 24);
                        reject(!preg_match('/^[a-f0-9]{24}$/D', $planSlot), 'Проверьте план приёма лекарств.');
                        $record['planSlot'] = $planSlot;
                    }
                    $entries[$entryId] = $record;
                }
                $settings = $backup['preferences'] + preferences([]);
                if (is_int($settings['hours'])) {
                    $settings['hours'] = (string)$settings['hours'];
                }
                $cards = recordStatsCards($settings['statsCards']);
                $state['preferences'] = recordPreferences($settings) + ['reminders'=>reminderSchedule((array) $settings['reminders']),
                    'statsCards'=>upgradedStatsCards($cards, (int)($backup['preferences']['statsCardsVersion'] ?? 1)),
                    'statsCardsVersion'=>PRESSURE_STATS_CARDS_VERSION,'postDoseReminder'=>recordPostDoseReminder($settings['postDoseReminder'])];
                $state['entries'] = $entries;
                unset($state['medicines']);
                if (isset($backup['medicines'])) {
                    reject(!is_array($backup['medicines']), 'Некорректный справочник лекарств.');
                    $state['medicines'] = [];
                    foreach ($backup['medicines'] as $medicineId => $medicine) {
                        reject(!is_string($medicineId) || $medicineId === '' || !is_array($medicine)
                            || !is_bool($medicine['archived'] ?? null), 'Некорректный справочник лекарств.');
                        checkMedicineId($medicineId);
                        $state['medicines'][$medicineId] = medicineRecord($medicine, $medicine['archived']);
                    }
                    foreach ($entries as $entry) {
                        reject(isset($entry['medicineId']) && !isset($state['medicines'][$entry['medicineId']]),
                            'В копии не найден препарат, связанный с приёмом.');
                    }
                }
                prepareMedicineCatalog($state);
                $state['dosePlan'] = restoreDosePlan($backup['dosePlan'] ?? [], $state['medicines']);
            } else {
                throw new JournalError('Действие недоступно.');
            }
            $state['version'] = ($state['version'] ?? 0) + 1;
            return publicJournal($state) + ($action === 'medicine' ? ['savedMedicineId'=>$id] : [])
                + ($savedFollowUpAt !== null ? ['savedFollowUpAt'=>$savedFollowUpAt] : []);
        });
        outputJson($result);
    } catch (PressureAccessDenied $error) {
        outputJson(['error'=>$error->getMessage(),'code'=>$error->reason],403);
    } catch (JournalSignInRequired $error) {
        outputJson(['error'=>'Войдите в журнал.'], 401);
    } catch (JournalError | JsonException $error) {
        outputJson(['error'=>$error instanceof JournalError ? $error->getMessage() : 'Некорректные данные.'], 422);
    } catch (Throwable $error) {
        error_log('Pressure journal: '.$error->getMessage());
        outputJson(['error'=>'Журнал недоступен. Проверьте права на закрытую папку данных.'], 503);
    }
}
?>
<!doctype html>
<html lang="<?= pressureLanguage() ?>" data-theme="dark" data-accent="<?= PRESSURE_DEFAULT_ACCENT ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#000000">
<script>
const pressureAppearance = (() => {
  const key = 'myworld.pressure.appearance:' + location.pathname;
  const systemTheme = matchMedia('(prefers-color-scheme:light)');
  const accents = <?= jsonText(PRESSURE_ACCENTS) ?>;
  const defaultAccent = <?= jsonText(PRESSURE_DEFAULT_ACCENT) ?>;
  const normalize = value => ({
    theme:['dark','light','auto'].includes(value?.theme) ? value.theme : 'dark',
    accent:accents.includes(value?.accent) ? value.accent : defaultAccent
  });
  let saved = normalize(null);
  try { saved = normalize(JSON.parse(localStorage.getItem(key))); } catch {}

  function apply(settings, remember = false) {
    const appearance = settings ? normalize(settings) : saved;
    if (remember && (appearance.theme !== saved.theme || appearance.accent !== saved.accent)) {
      saved = appearance;
      try { localStorage.setItem(key, JSON.stringify(saved)); } catch {}
    }
    const light = appearance.theme === 'light' || (appearance.theme === 'auto' && systemTheme.matches);
    document.documentElement.dataset.theme = light ? 'light' : 'dark';
    document.documentElement.dataset.accent = appearance.accent;
    document.querySelector('[name=theme-color]').content = light ? '#f2f2f7' : '#000000';
  }
  apply();
  return { apply, systemTheme };
})();
</script>
<meta name="csrf" content="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
<meta name="pressure-build" content="<?= pressureBuild() ?>">
<link rel="manifest" href="?manifest=1&amp;v=<?= PRESSURE_ICON_VERSION ?>">
<link rel="icon" type="image/png" sizes="192x192" href="?app-icon=192&amp;v=<?= PRESSURE_ICON_VERSION ?>">
<link rel="apple-touch-icon" sizes="180x180" href="?app-icon=180&amp;v=<?= PRESSURE_ICON_VERSION ?>">
<link rel="apple-touch-startup-image" href="?app-startup=1" media="(orientation: portrait)">
<meta name="apple-mobile-web-app-capable" content="yes">
<title><?= pressureHtml('Дневник давления') ?></title>
<?php
function pressureAppStyle(): string
{
    return <<<'PRESSURE_APP_CSS'
/* ============================================================================
   openGym — design system
   ----------------------------------------------------------------------------
   Rebuilt around four rules, each aimed at a specific "generated" tell in the
   previous sheet:

   1. ONE TYPE SCALE, MOSTLY REGULAR WEIGHT. The old sheet set font-weight 700/800
      on nearly every element, which flattens hierarchy — when everything shouts,
      position is the only cue left. Here weight carries meaning: 600 for a title,
      400 for its content, and size does the rest.
   2. A NEUTRAL SURFACE RAMP. Cards are near-neutral greys a few points apart, not
      saturated blue-greys. Colour is spent only on the accent and on status.
   3. HAIRLINES, NOT BORDERS. Separators are sub-pixel and inset past the icon
      rail, so a list reads as one object instead of a stack of outlined boxes.
   4. MOTION THAT ACKNOWLEDGES, NOT ANIMATES. Presses scale ~2%, transitions run
      140–220ms on an ease-out curve. Nothing bounces or slides for decoration.
   ========================================================================== */

/* ---------------------------------------------------------------- tokens -- */
:root {
  /* surfaces — dark is the default */
  --bg:        #000000;
  --bg-el:     #0e0e10;   /* elevated backdrop (sheets, bars) */
  --surface:   #1c1c1e;   /* card / grouped-list fill */
  --surface-2: #2c2c2e;   /* pressed + nested fill */
  --surface-3: #3a3a3c;   /* controls (segmented track, switch off) */
  /* Things that float over the page (the tour bubble, a dialog, the rest timer, a chart's tooltip,
     the back-to-top button): one step lighter than a card and edged with a hairline of light, so
     in the dark theme they read as lifted rather than as one more card under a shadow you cannot
     see on black (redesign 1.4.5, P11). In the light theme white with the shadow does that. */
  --surface-raised: #2c2c2e;
  --raised-line: rgba(255,255,255,.09);

  /* text */
  --label:     #ffffff;
  --label-2:   rgba(235,235,245,.60);
  --label-3:   rgba(235,235,245,.32);
  --label-4:   rgba(235,235,245,.18);
  --label-dim: rgba(235,235,245,.55);   /* .50 was 4.1:1 on a dialog's #2c2c2e; .55 is 4.7:1 there */

  /* lines */
  --sep:       rgba(84,84,88,.60);
  --sep-op:    rgba(84,84,88,.34);   /* for edges sitting over blur */
  --hair:      .5px;

  /* system palette (iOS dark values) */
  --blue:#0a84ff; --green:#30d158; --red:#ff453a; --orange:#ff9f0a;
  --yellow:#ffd60a; --teal:#40c8e0; --indigo:#5e5ce6; --pink:#ff375f;
  --purple:#bf5af2; --mint:#63e6e2; --brown:#ac8e68; --grey:#8e8e93;

  /* accent (per-account, synced) */
  --lime-accent:#a3e635;
  --sky-accent:#7dd3fc;
  --acc:  var(--green);
  --acc-2:#248a3d;
  --on-acc:#000000;
  --acc-soft: color-mix(in srgb, var(--acc) 16%, transparent);
  --acc-line: color-mix(in srgb, var(--acc) 38%, transparent);
  /* The accent as text, an icon or a focus ring: the accent itself in the dark theme. In the light
     theme the presets' fills (#34c759 green, #ff9500 orange, #ffcc00 yellow) are 2:1 on the page,
     so every accent-coloured word (Add set, Next, the progression line, links) takes a darker
     shade of the same hue that reaches 4.5:1 (design review 1.4.5). Fills keep --acc. */
  --acc-ink: var(--acc);

  /* geometry */
  --r-sm:8px; --r:12px; --r-lg:16px; --r-xl:22px; --r-card:14px;
  --pad:16px;
  --icon-stroke:1.7;

  /* type scale (redesign 1.4.5, P1): the iPhone's text styles, in rem so a browser's text size
     and zoom scale the words and the layout around them together. Every text size in the sheets
     and the views is one of these; what stays in px is a glyph (an icon's size) or a display
     figure inside a fixed box (the timer, a tile's number). Size, leading and tracking move as a
     set: tighter as the type grows, a hair looser as it shrinks (APPLE §15). */
  --fs-caption2:.6875rem;  /* 11: tab labels, badges */
  --fs-caption:.75rem;     /* 12: meta, axis text, small labels */
  --fs-footnote:.8125rem;  /* 13: subtitles, the small line over a title */
  --fs-subhead:.9375rem;   /* 15: secondary lines, values */
  --fs-callout:1rem;       /* 16: titles in dense lists, inputs */
  --fs-body:1.0625rem;     /* 17: body and row titles */
  --fs-title3:1.25rem;     /* 20: card titles, an exercise name */
  --fs-title2:1.375rem;    /* 22: a lead line */
  --fs-large:2.125rem;     /* 34: the page title (30 on a narrow phone, below) */
  --lh-tight:1.06; --lh-title:1.2; --lh-body:1.29; --lh-small:1.38;
  --ls-large:-.028em; --ls-title:-.021em; --ls-body:-.01em; --ls-small:-.004em;

  /* motion */
  --ease:cubic-bezier(.32,.72,0,1);
  --fast:140ms; --med:220ms;
  /* Pressed states (P13), one rule per tier, so a press feels the same wherever it lands:
     - rows (.item, .lrow.tap, .menu-item) fill with --press-fill and do not move: the iPhone's
       highlight for a table cell;
     - controls (.btn, .chip, a segment, a stepper) scale to --press-scale, and the small round
       ones (.iconbtn, a set's tick, a swatch) to --press-scale-sm, which reads at 30 px;
     - cards (.card.tappable, and a .card.tap-host when its primary is pressed) scale less,
       --press-scale-card, because they are larger.
     All of them answer on pointer-down within --fast, on --ease (EMIL: 100-160 ms press feedback,
     scale .95-.98; APPLE §1: feedback on touch-down, never on release). */
  --press-scale:.97; --press-scale-sm:.92; --press-scale-card:.985;
  --press-fill:var(--surface-2);
  /* Kept apart on purpose: a switch stretches its knob (the iPhone's own press), the tab bar's
     start button scales its disc, and a control that already sits on --surface-2 (the timer's
     buttons, a set's go button, the today row) fills one step further, to --surface-3. */

  /* The system bars the page is drawn under. env() is all a browser and the iOS app give; the
     Android WebView reports only the camera cutout there, and on Android 15, which draws the app
     under the status and navigation bars, the app passes the bars themselves as --native-sat and
     --native-sab (MainActivity.java). The larger one wins, so a WebView that learns to report
     the bars does not count them twice. */
  --sab:max(env(safe-area-inset-bottom,0px),var(--native-sab,0px));
  --sat:max(env(safe-area-inset-top,0px),var(--native-sat,0px));
  /* height of the connection indicator under the status bar, 0 while there is none — set by
     components/SyncBanner.jsx. Whatever starts at the top of the screen starts below it. */
  --conn:0px;
}

:root[data-theme="light"] {
  --lime-accent:#84cc16;
  --sky-accent:#075985;
  --bg:        #f2f2f7;
  --bg-el:     #f7f7fa;
  --surface:   #ffffff;
  --surface-2: #ececef;
  --surface-3: #e3e3e8;
  --surface-raised: #ffffff;
  --raised-line: rgba(60,60,67,.10);

  --label:     #000000;
  /* .75, not the system's .60: at .60 the secondary text was 3.5:1 on a white card and 3.2:1 on
     the grey page, under the 4.5:1 that 13-15px text needs. .75 is 5.2:1 and 4.9:1, still
     plainly the second voice next to the black (design review 1.4.5). */
  --label-2:   rgba(60,60,67,.75);
  --label-3:   rgba(60,60,67,.30);
  --label-4:   rgba(60,60,67,.16);
  --label-dim: var(--label-2);

  --sep:       rgba(60,60,67,.29);
  --sep-op:    rgba(60,60,67,.20);

  --blue:#007aff; --green:#34c759; --red:#ff3b30; --orange:#ff9500;
  --yellow:#ffcc00; --teal:#30b0c7; --indigo:#5856d6; --pink:#ff2d55;
  --purple:#af52de; --mint:#00c7be; --brown:#a2845e; --grey:#8e8e93;
  --acc-2:#248a3d;
  --on-acc:#ffffff;
}

/* The lime preset uses the logo's #a3e635. Far lighter than
   the system colours, so everything filled with it carries the brand's near-black (#0c0e12, 12.8:1)
   and a switch's white knob gets its hairline ring. With this accent the status green (a done day,
   a tick, the green settings tiles) is the same green, so the screen shows one green, not two; a
   glyph on a green tile turns dark with it (--on-green, below). In the light theme the fill steps to
   #84cc16, the next shade of the same lime, which still reads on white, and text takes #4a7a0e
   (4.6:1 on the page, 5.2:1 on a card). */
:root[data-accent="brand"] { --acc:var(--lime-accent); --acc-2:#84cc16; --on-acc:#0c0e12; --knob-ring:rgba(0,0,0,.28); --green:var(--lime-accent); --on-green:#0c0e12 }
:root[data-theme="light"][data-accent="brand"] { --acc-2:#65a30d; --green-ink:#4a7a0e; --win-ink:#4a7a0e }
/* Accent presets */
:root[data-accent="lime"]  { --acc:var(--green);  --acc-2:#248a3d; --on-acc:#000 }
:root[data-accent="sky"]   { --acc:var(--sky-accent); --acc-2:#38bdf8; --on-acc:#082635 }
:root[data-theme="light"][data-accent="sky"] { --acc-2:#0c4a6e; --acc-ink:var(--sky-accent); --on-acc:#fff }
:root[data-accent="orange"]{ --acc:var(--orange); --acc-2:#c76b00; --on-acc:#000 }
:root[data-accent="violet"]{ --acc:var(--purple); --acc-2:#8944ab; --on-acc:#fff }
:root[data-accent="pink"]  { --acc:var(--pink);   --acc-2:#d70036; --on-acc:#fff }
:root[data-accent="red"]   { --acc:var(--red);    --acc-2:#d70015; --on-acc:#fff }
:root[data-accent="teal"]  { --acc:var(--teal);   --acc-2:#0071a4; --on-acc:#000 }
:root[data-accent="gold"]  { --acc:var(--yellow); --acc-2:#b25000; --on-acc:#000; --knob-ring:rgba(0,0,0,.28) }
/* --acc-ink in the light theme, per preset: 4.5:1 or better on both --bg (#f2f2f7) and white. A
   colour of the user's own gets its --acc-ink inline from lib/accent.js (inkIn), to the same 4.5:1
   in both themes (redesign 1.4.5, P12). */
:root[data-theme="light"][data-accent="brand"] { --acc-ink:#4a7a0e }
:root[data-theme="light"][data-accent="lime"]  { --acc-ink:#1a7f37 }
:root[data-theme="light"][data-accent="orange"]{ --acc-ink:#a85200 }
:root[data-theme="light"][data-accent="violet"]{ --acc-ink:#8944ab }
:root[data-theme="light"][data-accent="pink"]  { --acc-ink:#d70036 }
:root[data-theme="light"][data-accent="red"]   { --acc-ink:#d70015 }
:root[data-theme="light"][data-accent="teal"]  { --acc-ink:#0071a4 }
:root[data-theme="light"][data-accent="gold"]  { --acc-ink:#8f5e00 }
/* Filled lime and teal buttons use dark labels for contrast in the light theme. */
:root[data-theme="light"][data-accent="lime"],
:root[data-theme="light"][data-accent="teal"]  { --on-acc:#000 }
:root[data-theme="light"][data-accent="brand"] { --on-acc:#0c0e12 }
:root[data-theme="light"][data-accent="violet"],
:root[data-theme="light"][data-accent="pink"],
:root[data-theme="light"][data-accent="red"]   { --on-acc:#fff }
/* Selected text and the text caret wear the accent too (#980), in both themes. The highlight is the
   38 % accent line, so the text on it stays the text colour and reads in light and dark alike;
   old Safari without color-mix() gets --acc-line's own stand-in (the @supports block below). The
   Android app's native selection handles follow it from the native side (BarIconsPlugin). */
::selection{background:var(--acc-line);color:inherit}
:root{caret-color:var(--acc-ink)}
input,textarea,[contenteditable]{caret-color:var(--acc-ink)}

/* Increase Contrast (iOS, macOS) and the other platforms' high-contrast settings. Apple's HIG
   asks custom colours to supply a "significantly more differentiated increased contrast option";
   the system colours below are the increased-contrast values from its colour table. Secondary
   text and hairlines get firmer too, since those are what fade first. The brighter dark-theme
   accents fall under 3:1 with white on a filled button (blue 2.2:1, red 2.9:1), so every accent
   takes black text there; the darker light-theme ones keep the inks chosen above. */
@media (prefers-contrast: more){
  :root{
    --blue:#5cb8ff; --green:#4ad968; --red:#ff6165; --orange:#ffa056;
    --yellow:#fedf43; --teal:#3bddec; --indigo:#a7aaff; --pink:#ff8ac4;
    --purple:#ea8dff; --mint:#54dfcb; --brown:#dba679; --grey:#aeaeb2;
    --label-2:rgba(235,235,245,.78); --label-3:rgba(235,235,245,.55); --label-4:rgba(235,235,245,.36);
    --label-dim:rgba(235,235,245,.66);
    --sep:rgba(84,84,88,.95); --sep-op:rgba(84,84,88,.8);
  }
  :root:not([data-theme="light"]){ --on-acc:#000 }
  :root[data-theme="light"]{
    --blue:#1e6ef4; --green:#008932; --red:#e9152d; --orange:#c55300;
    --yellow:#a16a00; --teal:#008198; --indigo:#564ade; --pink:#e7124d;
    --purple:#b02fc2; --mint:#008575; --brown:#956d51; --grey:#6c6c70;
    --label-2:rgba(60,60,67,.82); --label-3:rgba(60,60,67,.6); --label-4:rgba(60,60,67,.4);
    --label-dim:var(--label-2);
    --sep:rgba(60,60,67,.6); --sep-op:rgba(60,60,67,.5);
  }
  /* The brand's green keeps its own shades; its words go one step deeper (7:1 on white). */
  :root[data-theme="light"][data-accent="brand"]{ --green-ink:#3f6212; --acc-ink:#3f6212; --win-ink:#3f6212 }
}

/* ---------------------------------------------------------------- reset -- */
*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent}
/* Native controls (date and time pickers, scrollbars) follow the theme instead of drawing light on dark. */
:root{color-scheme:dark}
:root[data-theme="light"]{color-scheme:light}
html{
  /* 100%, not 16px: the reader's own text size is the root every rem in the type scale grows from (P1). */
  font-size:100%;background:var(--bg);overscroll-behavior:none;overflow-x:clip;
  -webkit-text-size-adjust:100%;
}
body{
  background:var(--bg);color:var(--label);
  font-family:-apple-system,BlinkMacSystemFont,'SF Pro Text','SF Pro Display','Segoe UI',Roboto,system-ui,sans-serif;
  font-size:var(--fs-body);line-height:var(--lh-body);letter-spacing:var(--ls-body);
  min-height:100vh;min-height:100dvh;overscroll-behavior-y:none;overflow-x:clip;
  -webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;
  touch-action:manipulation;
  font-variant-numeric:tabular-nums;
}
/* Opened from the Home Screen on iOS 26 the page is laid out one status bar short of the screen it
   is drawn on (WebKit bug 301108: viewport-fit=cover with the black-translucent status bar puts the
   content under the bar but sizes the viewport as if it stopped there), so anything fixed to the
   bottom (the tab bar) floats the top inset above the edge, 62px on an iPhone 17 Pro Max, with
   bare background under it. iOS grows the viewport once the page is dragged or a taller page is
   shown, and shrinks it again when a keyboard closes. A body at least as tall as the large
   viewport, which in an installed app is the whole screen, keeps the viewport full from the first
   frame. Installed apps only: in a Safari tab 100lvh is the toolbars' height taller than the page
   you can see, and a short page would scroll under them. */
@media (display-mode: standalone){body{min-height:100lvh}}
button{font:inherit;color:inherit;background:none;border:none;cursor:pointer;letter-spacing:inherit}
input,select,textarea{font:inherit;color:var(--label);letter-spacing:inherit}
img{max-width:100%}
a{color:var(--acc-ink);text-decoration:none}
:focus{outline:none}
:focus-visible{outline:2.5px solid var(--acc-ink);outline-offset:2px;border-radius:6px}
button,.chip,.tile,.item,.wday,.cal-d,.swatch,.hm-c,.lrow,.seg button,.stp button,.sld
{-webkit-user-select:none;user-select:none}
/* Text inside a row that gets typed somewhere else (the Zepp pairing code and address): a long
   press selects it, the copy button beside it is the quick way. */
.lrow .zepp-copyable{-webkit-user-select:text;user-select:text;-webkit-touch-callout:default}
.lrow .zepp-copyable+.btn.sm,.lrow-m+.btn.sm{margin-inline-start:8px;flex:none}

/* icons inherit colour and optical size from their context */
.icn{
  width:1em;height:1em;flex:none;display:block;
  fill:none;stroke:currentColor;stroke-width:var(--icon-stroke);
  stroke-linecap:round;stroke-linejoin:round;
}

@media (prefers-reduced-motion: reduce){*{animation:none!important;transition:none!important}}

/* A glyph (components/Glyph.jsx): openGym's icon by default, the system emoji with Settings →
   Icons on Emoji (data-icons on <html>, set by App.jsx). Both sit in the page, one shows. */
.glyph{display:inline-flex;align-items:center;vertical-align:-.125em;line-height:1}
.glyph > svg{display:block}
.glyph-e{display:none;font-style:normal}
:root[data-icons="emoji"] .glyph-e{display:inline}
:root[data-icons="emoji"] .glyph > svg{display:none}
/* The streak flame and the medals (components/Streak.jsx) carry their emoji inside the svg. */
:root[data-icons="emoji"] .glyph-svg > :not(.glyph-e){display:none}

/* ------------------------------------------------------------ type scale -- */
/* The roles are the --fs-* tokens at the top. These classes carry a role's size, leading and
   tracking as one set, for text that has no component rule of its own (P1, redesign 1.4.5: the
   views used to type 15 different sizes inline). Weight stays with the element. */
.t-caption{font-size:var(--fs-caption);line-height:1.33;letter-spacing:0}
.t-footnote{font-size:var(--fs-footnote);line-height:var(--lh-small);letter-spacing:var(--ls-small)}
.t-subhead{font-size:var(--fs-subhead);line-height:1.33;letter-spacing:var(--ls-body)}
.t-body{font-size:var(--fs-body);line-height:var(--lh-body);letter-spacing:var(--ls-body)}
.t-title3{font-size:var(--fs-title3);line-height:var(--lh-title);letter-spacing:var(--ls-title)}
.t-title2{font-size:var(--fs-title2);line-height:var(--lh-title);letter-spacing:var(--ls-title)}
.t-large{font-size:var(--fs-large);line-height:var(--lh-tight);letter-spacing:var(--ls-large)}

/* .dim is the quiet text (footnotes, "average effort", dates in a list): --label-dim, which holds
   4.5:1 on a card. It was --label-3, the system's tertiary grey, 2.4:1 to 2.7:1, and over 200 lines
   of real text used it (design review 1.4.5). The light theme has no room for a third grey that
   reads, so there it is the secondary one; --label-3 stays for placeholders, disabled things and
   hairline icons, which are not text to read. */
.muted{color:var(--label-2)} .dim{color:var(--label-dim)}
.small{font-size:var(--fs-footnote);line-height:var(--lh-small)}
.accent{color:var(--acc-ink)}
.capitalize{text-transform:capitalize}
/* exercise names and body-part/equipment terms arrive lowercase from the dataset,
   so tags and chips capitalise by default. Anything that is a unit or a sentence opts
   back out — blanket-capitalising turned "60 kg" into "60 Kg" and a whole hint into
   Title Case. The compound selectors are needed: .tag/.chip come later in this file
   and would otherwise win on source order. */
.nocap,.tag.nocap,.chip.nocap{text-transform:none}

/* ---------------------------------------------------------------- layout -- */
#app{
  padding:calc(var(--sat) + var(--conn) + 8px) var(--pad) calc(88px + var(--sab));
  max-width:560px;margin:0 auto;
}
/* Android 15 with the keyboard up: room to scroll the last field on a page above the keys.
   The tab bar stays where it is, under the keyboard, rather than riding up on it. */
:root[data-native-kb] #app,:root[data-native-kb] body.resting #app,:root[data-native-kb] body.no-tabbar.resting #app{padding-bottom:calc(88px + var(--native-kb))}
/* Keep the last workout controls clear of the mobile overlays without adding a second
   screenful of blank scroll space. The stacked rest timer needs the larger reserve. */
body.resting #app{padding-bottom:calc(166px + var(--sab))}
/* The workout screen has no tab bar (App.jsx): only the docked rest bar, when it is there. */
body.no-tabbar #app{padding-bottom:calc(24px + var(--sab))}
body.no-tabbar.resting #app{padding-bottom:calc(96px + var(--sab))}
.workout-end-spacer{height:0}
/* The end of a workout (Workout.jsx, P3): Add exercise and the session note as one inset list. */
.wk-end{margin-top:2px}
.wk-end-row{min-height:46px}
.wk-end-i{flex:none;font-size:var(--fs-title3);color:var(--label-2)}
.wk-end-row.acc,.wk-end-row.acc .wk-end-i{color:var(--acc-ink)}
.wk-end-row.has-note .wk-end-i{color:var(--gold-ink)}
.wk-end-note{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;line-clamp:2;overflow:hidden;overflow-wrap:anywhere}
.wk-end .lrow+.lrow::before{inset-inline-start:46px}
@keyframes viewfade{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:none}}
#app > .page.vfade{animation:viewfade var(--med) var(--ease)}
/* Drilling into a settings page and back (App.jsx pageMotion): the iPhone's own push and pop.
   The page slides, the window never scrolls sideways while it does. */
/* Only the page moves: no background and no edge shadow, not even during the slide. The page sits
   inside #app's side padding and is only as tall as its rows, so either one drew a floating, inset
   box: for as long as the page was open in 1.4.3, and for the length of the slide in build 45. */
@keyframes viewpush{from{transform:translateX(100%)}to{transform:none}}
@keyframes viewpop{from{transform:translateX(-28%);opacity:.7}to{transform:none;opacity:1}}
#app > .page.vpush{animation:viewpush .38s cubic-bezier(.32,.72,0,1)}
#app > .page.vpop{animation:viewpop .34s cubic-bezier(.32,.72,0,1)}
[dir="rtl"] #app > .page.vpush{animation-name:viewpush-rtl}
[dir="rtl"] #app > .page.vpop{animation-name:viewpop-rtl}
@keyframes viewpush-rtl{from{transform:translateX(-100%)}to{transform:none}}
@keyframes viewpop-rtl{from{transform:translateX(28%);opacity:.7}to{transform:none;opacity:1}}
#app:has(> .page.vpush),#app:has(> .page.vpop){overflow-x:clip}
/* The page an edge swipe back returns to (App.jsx Page `under`, lib/edge-swipe-back.js): laid
   out where #app lays out a page, fixed under the current one, at the scroll position it was
   left at (.page-in is moved up by it), hidden until the finger has committed to the swipe. */
#app > .page.under{
  position:fixed;top:0;left:0;right:0;bottom:0;z-index:0;overflow:hidden;
  padding:inherit;max-width:inherit;margin:0 auto;
  visibility:hidden;pointer-events:none;will-change:transform;
}

/* Connection indicator (components/SyncBanner.jsx): pinned under the status bar for as long as
   the app is not connected to a server. It carries the page's own ground and blur, like the
   pinned workout header, so rows scrolling under it read as under it; --conn is the height of
   its row, which #app and the pinned headers leave free. Above those headers (20, 40), below the
   tab bar (50), the timer and every sheet. The sentence is never cut: its last words are the ones
   that say the changes are kept, so a narrow phone gets a third line rather than an ellipsis. */
.conn-bar{
  position:fixed;inset-inline-start:0;inset-inline-end:0;top:0;z-index:45;
  padding:var(--sat) var(--pad) 0;
  background:var(--bg);background:color-mix(in srgb,var(--bg) 94%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px);
}
.conn-row{max-width:560px;margin:0 auto;padding:6px 0}
.conn{
  display:flex;align-items:center;gap:9px;width:100%;text-align:start;min-height:34px;
  padding-block:6px;padding-inline:12px 8px;border-radius:var(--r);
  background:linear-gradient(rgba(255,214,10,0.16),rgba(255,214,10,0.16)),var(--surface);background:color-mix(in srgb,var(--yellow) 16%,var(--surface));color:var(--label);font-size:var(--fs-footnote);line-height:1.3;
}
.conn .icn{flex:none;font-size:var(--fs-callout);color:var(--label-2)}
.conn-t{flex:1;min-width:0;overflow-wrap:break-word}
.conn-a{flex:none;padding:4px 10px;border-radius:99px;background:var(--surface-3);font-weight:600;white-space:nowrap}
button.conn:active{filter:brightness(1.12)}
.conn-bar.off .conn{background:var(--surface);background:color-mix(in srgb,var(--label-3) 18%,var(--surface))}
.conn-bar.bad .conn{background:linear-gradient(rgba(255,69,58,0.16),rgba(255,69,58,0.16)),var(--surface);background:color-mix(in srgb,var(--red) 16%,var(--surface))}
.conn-bar.bad .conn .icn{color:var(--red)}
/* a deliberate local setup: said, not flagged — one small line, no fill */
.conn-bar.quiet .conn-row{padding:2px 0 4px}
.conn-bar.quiet .conn{min-height:26px;padding-block:2px;padding-inline:4px 2px;background:none;color:var(--label-2);font-size:var(--fs-caption);gap:6px}
.conn-bar.quiet .conn .icn{font-size:var(--fs-footnote);color:var(--label-3)}
.conn-bar.quiet .conn-a{padding:2px 9px;font-size:var(--fs-caption);color:var(--acc-ink);background:var(--acc-soft)}
/* light: the green ink on its own 16% tint was 4.1:1; a shade darker is 5.7:1 */
:root[data-theme="light"] .conn-bar.quiet .conn-a{color:color-mix(in srgb,var(--acc-ink) 80%,#000)}
@supports not (color: color-mix(in srgb, red 50%, blue)){:root[data-theme="light"] .conn-bar.quiet .conn-a{color:var(--acc-ink)}}
/* its × (#454): beside the line, not inside its button, so hiding it never also connects */
.conn-bar.quiet .conn-row{display:flex;align-items:center;gap:2px}
.conn-x{flex:none;display:grid;place-items:center;width:26px;height:26px;border-radius:99px;color:var(--label-3);font-size:var(--fs-caption)}
.conn-x:active{background:var(--surface-2)}
:root[data-theme="light"] .conn-bar:not(.quiet) .conn-a{background:var(--surface)}
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){
  .conn-bar{background:var(--bg)}
}
/* large title, the way a nav bar does it */
.hdr{display:flex;align-items:flex-end;justify-content:space-between;gap:12px;margin:8px 0 18px}
/* The title block gives way, the button on the right never does: a flex item will not shrink
   below its longest word, so "Упражнения" at 34px or "Hi Bartholomew_Jones" used to push the
   gear / "By muscle" past the screen edge. Two things follow from letting it shrink. Below 420px
   — every phone width we test — the title drops a step to 30px, because the 95 to 125px the
   Library button leaves the Polish and Russian titles is less than half of "Ćwiczenia" or
   "Упражнения" at 34px and they came apart into three lines; at 30px all 14 packs take two at
   most. And a word that still does not fit is broken with overflow-wrap:break-word, which moves
   the whole word to the next line first and breaks it only if it does not fit there either —
   `anywhere` broke "Bartholomew_Jones" mid-word even at 412px, where a line of its own was
   waiting for it. hyphens:auto goes with them: the hyphen costs a character's worth of width in
   a box this tight, and that is what turned "Упражнения" into "Упра / жнен / ия". */
.hdr>div{min-width:0}
.hdr>.btn{flex:none}
.hdr>.hdr-actions{display:flex;align-items:center;gap:8px;flex:none}
.hdr h1{font-size:var(--fs-large);line-height:var(--lh-tight);font-weight:700;letter-spacing:var(--ls-large);overflow-wrap:break-word}
/* the page title drops a step on phone widths (the Library's header leaves it the least room) */
@media (max-width:420px){:root{--fs-large:1.875rem}}
:root[data-text-size="large"]{font-size:112.5%}
.hdr .sub{color:var(--label-2);font-size:var(--fs-subhead);letter-spacing:-.006em;margin-top:4px}
/* Library: the count line runs under the title row at full width instead of beside the "By muscle"
   button, which left it ~200px on a phone: the catalogue count plus your own exercises stays one
   line in every language. The ellipsis is only the safety net (the strings are kept short), and
   text-overflow follows the text direction, so Arabic clips on its own end. */
.hdr.lib-hdr{flex-wrap:wrap;align-items:center;row-gap:0}
.hdr.lib-hdr>.sub.lib-count{flex:1 0 100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
@media (max-width:360px){.hdr.lib-hdr>.sub.lib-count{white-space:normal;overflow:visible;text-overflow:clip}}
/* With the Community button (LIBRARY=on) three buttons share the row: at 360 px "By muscle" broke
   in two and Ladders ran off the screen (full QA 146). Each keeps one line, and the row wraps. */
.hdr.lib-hdr .lib-hdr-btns{flex-wrap:wrap;row-gap:6px;min-width:0}
.hdr.lib-hdr .lib-hdr-btns .btn{white-space:nowrap}

.iconbtn{
  width:36px;height:36px;border-radius:50%;flex:none;
  background:var(--surface);color:var(--label);
  display:flex;align-items:center;justify-content:center;font-size:1.125rem;
  transition:background var(--fast),transform var(--fast);
}
.iconbtn:active{transform:scale(var(--press-scale-sm))}
/* invisible hit-area extension: these look right at their size but fall short of a
   finger-sized target, so the pseudo element widens what the tap lands on without
   changing the painted box. Segmented buttons sit flush against each other, so they
   only grow vertically or the neighbour would steal the edge of the tap. */
.iconbtn,.chip,.seg button,.helpbtn{position:relative}
.iconbtn::before,.chip::before,.seg button::before,.helpbtn::before{content:'';position:absolute;inset:-6px}
.seg button::before{inset:-6px 0}
/* More of the same (tap-target probe, 1.4.5 UX round): the guest line's × was 26 px, the links
   under About 15 px tall, a small button 35, a switch 31. Each keeps its painted size and gets a
   target of about 44 px. Vertical only where a neighbour sits beside it. */
.conn-x,button.conn,.btn.sm,.sp-back,.sw,.bw-rate,.weekly-volume-toggle,.slevel-about,.sp-version a{position:relative}
.conn-x::before,button.conn::before,.btn.sm::before,.sp-back::before,.sw::before,.bw-rate::before,.weekly-volume-toggle::before,.slevel-about::before,.sp-version a::before{content:'';position:absolute;inset:-5px 0}
/* The ×: up and down by 9, and sideways out to the screen edge (the bar's own padding), not
   back over the line beside it: 9 px to the left took the right edge of its "Sign in" pill. */
.conn-x::before{inset:-9px;inset-inline:-2px calc(-1 * var(--pad))}
.sw::before{inset:-7px 0}
.bw-rate::before{inset:-6px 0}
.weekly-volume-toggle::before{inset:-11px 0}
.slevel-about::before,.sp-version a::before{inset:-14px -4px}
/* The About links sit on neighbouring lines, so their targets overlap. The words of every link
   lie above every target (views/Settings.jsx wraps them), so a tap on a link's words always
   opens that link, and only the gaps between the lines go to the nearer one. */
.sp-version{position:relative;z-index:0}
.sp-version a>span{position:relative;z-index:1}
.iconbtn.on-ss{background:var(--acc-soft);color:var(--acc-ink)}
.iconbtn:disabled{opacity:.32}

h4.sec{
  font-size:var(--fs-footnote);font-weight:400;letter-spacing:-.004em;color:var(--label-2);
  text-transform:none;margin:22px 0 8px;padding:0 4px;
}
.card h2{
  font-size:var(--fs-footnote);font-weight:400;letter-spacing:-.004em;color:var(--label-2);
  text-transform:none;margin:0 0 12px;
}
.row{display:flex;align-items:center;gap:12px}
.row.between{justify-content:space-between}
/* The body-weight card header (Home and Stats): title on the left, Goal + Log on the right. In
   German the title and the two buttons ("Ziel", "+ Eintragen") outgrow a 320px card by about
   55px, so the button pair may drop to a second line — still flush right, hence the auto margin. */
/* One card header for Home (components/CardHead.jsx, redesign 1.4.5 P2): icon, a small line, a
   17/600 title, an optional subtitle, at most one trailing control. */
.card-head{display:flex;align-items:center;gap:8px;min-width:0}
.card-head-main{display:flex;align-items:center;gap:10px;flex:1;min-width:0;text-align:start;color:inherit}
.card-head-toggle{padding:0;border:0;background:none;font:inherit;cursor:pointer}
.card-head-t{display:flex;flex-direction:column;gap:1px;flex:1;min-width:0}
.card-head-title{font-size:var(--fs-body);font-weight:600;line-height:1.25;letter-spacing:var(--ls-body);overflow-wrap:break-word;text-wrap:balance}
.card-head-sub{font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.card-head-g{flex:none;display:grid;place-items:center;width:29px;height:29px;font-size:var(--fs-title2)}
.card-head>.iconbtn{flex:none;width:30px;height:30px;font-size:.875rem}
/* the card × owns its corner (card dismiss pass): 54 x 50 px, from the 8px gap before it to the
   card's padding edge, so a slightly-off tap still puts the card away (UUX touch-target-size) */
.card-head>.iconbtn::before{inset-block:-10px;inset-inline:-8px -16px}
.card-head>.chev{flex:none}
.card-head+*{margin-top:10px}
.card-head-indent{padding-inline-start:39px}
.card-head+.streak-meta-line{margin-top:2px}
.card-head+.ch-mini,.card-head+.streak-party{margin-top:8px}
.bw-head{flex-wrap:wrap;row-gap:8px}
.bw-head>.row{margin-inline-start:auto}
.bw-rate{display:flex;align-items:center;flex-wrap:wrap;gap:4px 8px;width:100%;margin-top:6px;padding:6px 2px;background:none;border:0;color:var(--label-2);font:inherit;font-size:var(--fs-subhead);line-height:1.3;text-align:start;cursor:pointer}
/* font:inherit above undid the .small on the button, so the trend line came out at the card's 17px
   and, on a 320px phone, broke into icon / two lines / a lone chevron (design review 1.4.5). */
/* one line of icon, words and chevron: the words wrap inside their own box, the chevron stays at the end */
.bw-rate{flex-wrap:nowrap}
.bw-rate-t{min-width:0}
.rate-range{display:grid;gap:8px;margin:14px 0 8px}

/* ----------------------------------------------------------------- card -- */
.card{
  background:var(--surface);border-radius:var(--r-card);
  padding:16px;margin-bottom:12px;
}
.card .big{font-size:1.875rem;font-weight:600;letter-spacing:-.026em;line-height:1.1}
/* A whole card that opens something (check-in, the streak's calendar, the advent card) answers the
   press the way a button does. A scale, not a fill: the seasonal cards bring their own ground. */
.card.tappable{transition:transform var(--fast) var(--ease)}
.card.tappable:active{transform:scale(var(--press-scale-card))}

/* Card dismiss pass (1.4.4): one pattern for a card or a row that opens something AND holds a
   control of its own (the recap's ×, the streak's weekly-sets line, Add to my plan, the quick add,
   Plan, a past workout's picture). The card is not a button. Its primary is a real <button>
   (.tap-main: CardHead's text, or a row's name) whose ::after stretches over the whole card, and the
   other controls are siblings layered above that cover. So:
   - a tap on or near the × lands on the × and nothing else, with no stopPropagation anywhere;
   - the card's press (the scale, or a row's fill) answers the primary only, never the ×;
   - a screen reader meets two plain buttons, one name each, never a button inside a button.
   (UUX touch-target-size / press-feedback / Semantic native controls; APPLE §10 hit padding;
   EMIL press feedback; WIG no nested interactive elements.) */
.tap-host{position:relative;isolation:isolate}
.tap-main{padding:0;margin:0;text-align:start;cursor:pointer;-webkit-tap-highlight-color:transparent}
.tap-main::after{content:'';position:absolute;inset:0;z-index:1;border-radius:var(--r-card)}
.tap-main:focus-visible{outline:none}
.tap-main:focus-visible::after{outline:2.5px solid var(--acc-ink);outline-offset:2px}
/* every other control in the card sits above the cover; position only where nothing set one */
:where(.tap-host) :where(button, a[href], input, select, textarea, [role="button"]):not(.tap-main){z-index:2}
:where(.tap-host button:not(.tap-main), .tap-host a[href], .tap-host [role="button"]){position:relative}
/* the routine editor's grip picks the row up with a mouse, so it stays reachable above the cover */
.tap-host [data-drag-handle]{position:relative;z-index:2}
.card.tap-host{transition:transform var(--fast) var(--ease)}
.card.tap-host:has(.tap-main:active){transform:scale(var(--press-scale-card))}
.item.tap-host:has(.tap-main:active),.wd-ex.tap-host:has(.tap-main:active){background:var(--press-fill)}
.wd-ex .tap-main::after{border-radius:10px}
.wd-ex .item-open{display:flex;flex-direction:column}
:where(.wd-ex .item-open)>span{display:block}

/* ------------------------------------------------------ inset group list -- */
.sect{margin-bottom:22px}
.sect-t{
  font-size:var(--fs-footnote);font-weight:400;color:var(--label-2);
  letter-spacing:-.004em;padding:0 4px 7px;display:block;
}
.sect-b{background:var(--surface);border-radius:var(--r-card);overflow:hidden}
.sect-f{font-size:var(--fs-footnote);color:var(--label-2);padding:7px 4px 0;line-height:1.38}
/* A full-width button straight above a grouped list (Programmes: "New programme", then "Starter
   programmes") kept 4px from the list's heading, which made the two read as one block. */
.btn+.sect{margin-top:22px}

.lrow{
  display:flex;align-items:center;gap:12px;width:100%;text-align: start;
  padding:11px 14px;min-height:46px;position:relative;color:var(--label);
  background:none;
}
/* hairline starts after the icon rail so the list reads as one object */
.lrow+.lrow::before{
  content:'';position:absolute;inset-inline-start:14px;inset-inline-end:0;top:0;height:var(--hair);background:var(--sep);
}
.lrow:has(.lrow-i)+.lrow:has(.lrow-i)::before{inset-inline-start:55px}
.lrow.tap:active{background:var(--press-fill)}
.lrow-i{
  width:29px;height:29px;border-radius:7px;flex:none;font-size:1.125rem;
  display:flex;align-items:center;justify-content:center;
  background:var(--tint,var(--acc));color:#fff;
}
/* A tile on the accent itself (no tint of its own, or the accent passed as one) takes the text
   colour made for the accent, and a green tile the one made for green: white on the brand's light
   green was 1.5:1. :where() keeps these as weak as .lrow-i, so a class that paints its own tile
   (.rec-i, .act-i, .rest) still wins. */
:root{--on-green:#fff}
.lrow-i:where(:not([style]),[style*="var(--acc)"]){color:var(--on-acc)}
.lrow-i:where([style*="var(--green)"]){color:var(--on-green)}
/* The title column never shrinks below its own longest word. With a basis of 0 and min-width:0 it
   only got what a capped value left over, and on a 320px phone "Progression" (96px) was painted over
   by "Linear progression" in a 37px box; min-width:auto — the flex default — is exactly the floor
   that case wants. A fixed 104px floor fixed that row and starved the rest: the backfill sheet's Date
   and Start-time rows have nothing but the title to give, so the floor shoved their fixed-width
   .timef off a 320px screen, and a short title like "Routine" (63px) took 104px away from the value
   beside it until "Freies Training" ellipsised. Asking only for the longest word takes nothing a row
   did not already owe the title. .lrow-t does not ellipsise on purpose — long settings titles wrap
   onto a second line — and the value next to it shrinks and ellipsises instead (below). */
.lrow-m{flex:1;min-width:auto;display:flex;flex-direction:column;gap:1px}
.lrow-t{font-size:var(--fs-body);letter-spacing:-.012em;line-height:1.25}
.lrow-s{font-size:var(--fs-footnote);color:var(--label-2);line-height:1.3}
/* Settings → Account ID: a machine string, so a machine face, small, and free to break anywhere
   rather than push the row past a phone's edge. */
.acct-id{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:var(--fs-caption);overflow-wrap:anywhere}
/* flex:none would let a long value ("Follow the routine (Linear progression)") run straight
   through the title next to it, since the title's column only holds out for its longest word.
   Letting the value shrink and ellipsise instead keeps the two out of each other's way.
   The cap is max-width, not flex-basis: .lrow-m is flex:1, so its basis is 0 and it absorbs
   none of the shrink — a long value would otherwise take the whole row and squeeze the title
   to 21px. A basis of 45% fixes that but reserves the space even for "3", costing the title
   141px on the rows that need it most. A cap does neither. */
.lrow-v{color:var(--label-2);font-size:var(--fs-body);letter-spacing:-.012em;flex:0 1 auto;max-width:55%;min-width:0;
  overflow:hidden;text-overflow:ellipsis;white-space:nowrap;text-align: end}
/* A row with a subtitle as well as a value (Settings → Workout → "Rest between warm-ups") is already
   two lines tall, so the value may take two lines too instead of holding 55% of the row on one: the
   title column was left its longest word and stacked "Rest / between / warm-ups" one word a line
   (design review 1.4.5). */
.lrow:has(.lrow-s)>.lrow-v{max-width:44%;white-space:normal;overflow:visible;text-overflow:clip;overflow-wrap:break-word;text-wrap:balance}
/* Still too tight on a phone when the value is words, not a number: in German "Wie die
   Arbeitssätze" beside "Pause vor der nächsten Übung" left the title a narrow column (QA 1.4.5).
   There the value moves under the subtitle, the way Settings' root rows show their preview
   (.sp-root-row below); Row adds .lrow-vlong only to rows with an icon, a subtitle and a long
   worded value. Wider screens keep it beside the title. */
@media (max-width:430px){
  .lrow.lrow-vlong{display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;column-gap:12px;row-gap:3px}
  .lrow.lrow-vlong>.lrow-i{grid-column:1;grid-row:1 / span 2}
  .lrow.lrow-vlong>.lrow-m{grid-column:2;grid-row:1}
  .lrow.lrow-vlong>.lrow-v{grid-column:2;grid-row:2;max-width:none;text-align:start;font-size:var(--fs-subhead);color:var(--label)}
  .lrow.lrow-vlong>.lrow-c{grid-column:3;grid-row:1 / span 2}
}
.lrow-c{color:var(--label);font-size:var(--fs-subhead);flex:none;--icon-stroke:2.4}
.lrow-k{color:var(--acc-ink);font-size:var(--fs-body);flex:none;--icon-stroke:2.4}
.lrow.danger,.lrow.danger .lrow-t{color:var(--red)}
/* A routine slot's backup (#978): the name and plan open its own settings, the cross beside it
   removes it. Two buttons side by side, since a button may not hold another. */
.backup-row{padding-block:0;gap:4px}
.backup-open{display:flex;align-items:center;gap:12px;flex:1;min-width:0;min-height:46px;padding:11px 0;
  background:none;border:0;color:inherit;font:inherit;text-align:start;cursor:pointer}
.backup-open:active{opacity:.6}
.backup-open:focus-visible{outline:2px solid var(--acc);outline-offset:2px;border-radius:6px}
/* A warning under a settings row reads at subtitle size: a sentence, not a row title. */
.lrow.backup-lost .lrow-t{font-size:var(--fs-footnote);line-height:1.3;color:var(--label-2);letter-spacing:0}
/* The Stats exercise name gets its own line so long names cannot run into the title.
   Two columns only — label/value on the left, chevron on the right — so this is for rows
   WITHOUT an icon. `.lrow-i` is not placed here; on a row that has one it would auto-place
   into the grid and push the layout around. Give it a leading column before using this
   anywhere else. */
.lrow.lrow-stack-value{
  display:grid;grid-template-columns:minmax(0,1fr) auto;grid-template-rows:auto auto;
}
.lrow.lrow-stack-value .lrow-m{grid-column:1;grid-row:1}
.lrow.lrow-stack-value .lrow-v{grid-column:1;grid-row:2;width:100%;max-width:none;text-align:start}
.lrow.lrow-stack-value .lrow-c{grid-column:2;grid-row:1 / span 2;align-self:center}
/* an (i) before a row's control: painted small and dim so the control stays the loud thing,
   but with a finger-sized target like everything else — the padding is the hit area and the
   vertical negative margin keeps it from making the row taller. The horizontal ones pull the
   hit area back under the row's own 12px gap instead of adding to it. */
.helpbtn{
  color:var(--label-3);font-size:var(--fs-callout);background:none;line-height:0;flex:none;
  margin-block:-11px;margin-inline:-4px -2px;padding:11px 4px;
}
.helpbtn:active{color:var(--label)}

/* -------------------------------------------------------------- buttons -- */
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:7px;width:100%;
  padding:14px 18px;border-radius:var(--r);font-size:var(--fs-body);font-weight:600;
  letter-spacing:-.012em;background:var(--surface-2);color:var(--label);
  transition:transform var(--fast) var(--ease),background var(--fast),opacity var(--fast);
}
.btn .icn{font-size:1.1875rem}
.btn:active{transform:scale(var(--press-scale))}
.btn.primary{background:var(--acc);color:var(--on-acc)}
.btn.primary:active{background:var(--acc-2)}
.btn.tinted{background:var(--acc-soft);color:var(--acc-ink)}
.btn.danger{background:rgba(255,69,58,0.15);background:color-mix(in srgb,var(--red) 15%,transparent);color:var(--red)}
.btn.ghost,.btn.plain{background:none;color:var(--acc-ink);font-weight:400}
/* a ghost or plain button is a control: it scales like the others, no fill flash (P13) */
/* The quiet text button: Cancel and Done under a sheet's main button, "Lost access?" and "Continue
   without account" under sign-in, "Finish workout early". Every one of them is written ghost + dim,
   but .btn.ghost outranked .dim, so they all came out in the accent, as loud as the action above
   them. Secondary grey, not the tertiary .dim: these are still words to read (design review 1.4.5). */
.btn.ghost.dim,.btn.plain.dim{color:var(--label-2)}
.btn.ghost.dim{text-wrap:balance}   /* no lone last word: "Übungen" under "Training vorzeitig beenden" */
.btn.sm{padding:8px 14px;width:auto;font-size:var(--fs-subhead);border-radius:var(--r-sm);gap:5px}
.btn.sm .icn{font-size:var(--fs-callout)}
.btn.xs{padding:5px 10px;width:auto;font-size:var(--fs-footnote);border-radius:7px;gap:4px}
.btn:disabled{opacity:.32;pointer-events:none}
.weekly-volume-toggle{padding-block:0}
.weekly-volume-toggle .icn{transition:transform var(--fast) var(--ease)}
.weekly-volume-toggle[aria-expanded="true"] .icn{transform:rotate(180deg)}

/* ----------------------------------------------------------- tab bar ----- */
/* Nearly opaque, and deliberately so. At the old 72% the page read straight through the bar
   and the labels had to compete with whatever was scrolling behind them — nobody needs to read
   the content under a navigation bar. 94% keeps a hint of movement behind the glass without
   letting text through. The blur is also down from 24px to 10px: this is a fixed element, so
   the WebView recomposites the blurred region on every scroll frame, and on Android that is
   the single most expensive thing on the screen. See @supports below for the no-blur case. */
#tabbar{
  position:fixed;inset-inline-start:0;inset-inline-end:0;bottom:0;z-index:50;
  display:flex;justify-content:space-around;align-items:flex-end;
  padding:7px 6px calc(6px + var(--sab));
  background:var(--bg-el);background:color-mix(in srgb,var(--bg-el) 94%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px);
  border-top:var(--hair) solid var(--sep-op);
}
:root[data-theme="light"] #tabbar{background:rgba(249,249,251,.94)}
/* 11px: the minimum text size Apple's HIG gives for iOS (11 pt) */
#tabbar button{
  flex:1;display:flex;flex-direction:column;align-items:center;gap:3px;
  color:var(--label-2);font-size:var(--fs-caption2);font-weight:500;letter-spacing:.005em;padding-top:3px;
  transition:color var(--fast);
}
/* The inactive tint is semi-transparent, so wherever two strokes cross inside an
   icon (the calendar's hangers over its frame, the divider's caps on its sides)
   the alpha doubled up and the icon read as a stack of loose layers. Carrying the
   fade on the <svg> instead of in the stroke colour flattens the icon first and
   fades it as one shape — and it does that for every icon, not just this one. */
#tabbar button .icn{font-size:1.5625rem;--icon-stroke:1.65;color:var(--label)}
#tabbar button.on{color:var(--acc-ink)}
#tabbar button.on .icn{--icon-stroke:2;color:inherit;opacity:1}
/* A connection problem while the banner is switched off (Settings → Show connection status):
   a dot on the Home tab and on the Settings gear. */
#tabbar .tab-ic{position:relative;display:inline-flex}
.tab-dot{
  position:absolute;top:-1px;right:-3px;width:8px;height:8px;border-radius:50%;
  background:var(--orange);box-shadow:0 0 0 2px var(--bg-el);pointer-events:none;
}
.iconbtn .tab-dot{top:5px;right:5px;box-shadow:0 0 0 2px var(--bg)}
#tabbar button.start{margin-top:-24px}
#tabbar button.start .cir{
  width:52px;height:52px;border-radius:50%;background:var(--acc);color:var(--on-acc);
  display:flex;align-items:center;justify-content:center;position:relative;
  box-shadow:0 6px 18px -4px var(--acc);box-shadow:0 6px 18px -4px color-mix(in srgb,var(--acc) 55%,transparent);
  transition:transform var(--fast) var(--ease);
}
#tabbar button.start:active .cir{transform:scale(.93)}
#tabbar button.start .cir .icn{font-size:1.625rem;--icon-stroke:2;color:inherit;opacity:1}
#tabbar button.start span{color:var(--acc-ink);font-weight:600}
#tabbar button.start .tab-time{font-variant-numeric:tabular-nums}
/* `.cir` is itself a <span>, so the label rules above and below reach it too and
   outrank the `.cir` block — which is how the running state ended up painting an
   orange play glyph onto an orange disc. Both states restate their own colour.
   The disc is orange in either theme, so its glyph is black, not `--on-acc`. */
#tabbar button.start .cir{color:var(--on-acc)}
#tabbar button.start.rec .cir{background:var(--orange);color:#000;box-shadow:0 6px 18px -4px var(--orange);box-shadow:0 6px 18px -4px color-mix(in srgb,var(--orange) 55%,transparent)}
#tabbar button.start.rec span{color:var(--orange-ink)}   /* the running clock is read: #ff9500 was 2.1:1 on the light bar */
#tabbar button.start.rec .cir::after{
  content:'';position:absolute;inset:0;border-radius:50%;
  border:2px solid var(--orange);animation:ping 1.9s var(--ease) infinite;
}
@keyframes ping{0%{transform:scale(1);opacity:.7}100%{transform:scale(1.45);opacity:0}}

/* NOTE on every backdrop-filter pair in this file: the -webkit- line comes first and the
   standard property last, which is the order a prefixed/standard pair wants — whichever is
   written last wins in the cascade, and that should be the standard name.

   Where backdrop-filter is genuinely unsupported there is no glass either — only the alpha,
   and the page shows through unblurred, which is the worst of both. Older Android WebViews
   never had it, and "reduce transparency" accessibility settings drop it. Those surfaces go
   fully opaque instead. Keep this in sync with the rules above. */
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){
  #tabbar{background:var(--bg-el)}
  :root[data-theme="light"] #tabbar{background:#f9f9fb}
  #timer{background:var(--surface-raised)}
  #toast{background:var(--surface-2)}
}
/* The setting itself, read directly. The @supports fallback above only fires where backdrop-filter
   is missing; a browser that has it keeps the bars see-through even with Reduce Transparency on.
   Same opaque fills, on every translucent surface. */
@media (prefers-reduced-transparency: reduce){
  #tabbar,#timer,#toast,.conn-bar,.whdr.stick,.stats-index,.tr-bulk,.gl-sticky{-webkit-backdrop-filter:none;backdrop-filter:none}
  .pp-pill{-webkit-backdrop-filter:none;backdrop-filter:none;background:rgba(0,0,0,.78)}
  .tr-bulk{background:var(--bg-el)}
  #tabbar{background:var(--bg-el)}
  :root[data-theme="light"] #tabbar{background:#f9f9fb}
  #timer{background:var(--surface-raised)}
  #toast{background:var(--surface-2)}
  .conn-bar,.whdr.stick,.stats-index,.gl-sticky{background:var(--bg)}
  /* The badges over an animation and the dim behind a sheet: no frost, and the badge gets a
     darker pill so its white text no longer depends on what the picture shows behind it. */
  .exmedia .gifhint,.exmedia .giftoggle,.mback{-webkit-backdrop-filter:none;backdrop-filter:none}
  .exmedia .gifhint,.exmedia .giftoggle{background:rgba(0,0,0,.8)}
}

/* ------------------------------------------------------------ week strip -- */
.week{display:flex;justify-content:space-between;gap:4px}
.wday{
  flex:1;text-align:center;padding:8px 2px 9px;border-radius:10px;
  background:none;border:none;transition:background var(--fast);
}
/* The weekday initials in the readable grey and in their own case (Mo, Tu), as the Plan list writes
   them: the tiny tracked capitals in the faint grey were 2.6:1 (design review 1.4.5). */
.wday .lbl{font-size:var(--fs-caption);color:var(--label-2);font-weight:500;letter-spacing:0}
.wday .num{font-size:var(--fs-body);font-weight:400;margin:4px 0;letter-spacing:-.012em}
.wday .dot{width:5px;height:5px;border-radius:50%;background:transparent;margin:0 auto}
.wday .dot.plan{background:var(--label-3)}
.wday .dot.ovr{background:var(--orange)}
.wday .dot.done{background:var(--acc)}
/* a day off with a note on it (#261, lib/day-notes.js): the same colour on every calendar */
.wday .dot.noted{background:var(--indigo)}
.wday:active{background:var(--press-fill)}
.wday.today .num{
  background:var(--acc);color:var(--on-acc);font-weight:600;
  width:31px;height:31px;border-radius:50%;display:flex;align-items:center;
  justify-content:center;margin:2px auto;
}

/* ----------------------------------------------------------------- list -- */
.list{display:flex;flex-direction:column;gap:8px}
.item{
  display:flex;align-items:center;gap:12px;background:var(--surface);
  border-radius:var(--r-card);padding:10px 12px;min-height:60px;
  transition:background var(--fast);text-align: start;width:100%;
}
.item:not(.tap-host):active{background:var(--press-fill)}
.routine-list{position:relative}
/* The routine editor's rail (P4): the superset link beside Move up over Move down. Each button is
   40px wide; up and down reach into the row's padding, so each is a 40x40 target and the link a
   40px square, where they were 28x24 and 32x28 in three separate places. */
.re-rail{flex:none;display:grid;grid-template-columns:40px 40px;grid-template-rows:30px 30px;column-gap:4px;align-items:stretch;margin-block:-4px}
.re-rail .iconbtn{width:auto;height:auto;border-radius:9px;font-size:var(--fs-subhead);position:relative;background:var(--surface-2)}
.re-rail .re-link{grid-column:1;grid-row:1 / span 2;align-self:center;height:40px}
.re-rail .re-up{grid-column:2;grid-row:1;border-end-start-radius:4px;border-end-end-radius:4px}
.re-rail .re-down{grid-column:2;grid-row:2;margin-top:2px;border-start-start-radius:4px;border-start-end-radius:4px}
.re-rail .re-up::before{inset:-10px -2px 0}
.re-rail .re-down::before{inset:0 -2px -10px}
.re-rail .re-link::before{inset:-2px}
.re-rail span.re-link{display:block}
.re-rail .iconbtn.on-ss{background:var(--acc-soft);color:var(--acc-ink)}
/* the routine's actions (P4): a grouped list, then Delete apart, red, saying what it removes */
.re-acts{margin-top:14px}
.re-acts+.re-acts{margin-top:22px}
.re-act-i{flex:none;font-size:var(--fs-title3);color:var(--acc-ink)}
.re-danger .re-act-i{color:var(--red)}
.re-acts .lrow+.lrow::before{inset-inline-start:46px}
.lrow:disabled{opacity:.45;cursor:default}
/* the exercise sheet's Delete (P6): its own group at the end of the sheet */
.ex-del{margin-top:24px}
.ex-del+.ex-del{margin-top:16px}
.ex-del-i{flex:none;font-size:var(--fs-title3)}
.ex-merge-i{color:var(--acc-ink)}
.lrow:disabled:active{background:none}
/* One column at every width (#277), whatever page it is on. The desktop layout puts the #app
   lists outside a .narrow page in two columns, and before the .narrow rule below won on
   specificity this list sat in that grid on a computer, while the reorder measures its rows top
   to bottom and draws the drop line across the whole list: an exercise dragged just below the
   next one in its column landed at the end. Supersets ("the exercise above") read as a column too. */
#app .list.routine-list{display:flex;flex-direction:column}
.routine-drag-row{touch-action:pan-y;-webkit-touch-callout:none;position:relative;transition:transform var(--fast) var(--ease)}
.routine-list.is-reordering{user-select:none;-webkit-user-select:none}
.routine-list.is-reordering .routine-drag-row{transition:none}
.routine-drag-row.is-dragging{z-index:2;pointer-events:none}
.routine-drag-row.is-dragging .item{box-shadow:0 10px 28px rgba(0,0,0,.22);background:var(--surface-2)}
.routine-drop-indicator{
  position:absolute;left:6px;right:6px;height:3px;border-radius:99px;
  background:var(--acc);transform:translateY(-50%);pointer-events:none;z-index:3;
}
/* The drag handle (#277, #114). A long press anywhere on a row reorders it on every device,
   but nothing on screen said so, and with a mouse nobody holds a row to find out. So a pointer
   device gets the grip it looks for, with a grab cursor, and pressing it picks the row up at
   once (RoutineEdit.jsx). A touch screen keeps the long press and the row's full width. */
.routine-grip{
  display:none;flex:none;align-self:stretch;align-items:center;margin:-10px -6px -10px -4px;padding:0 4px;
  color:var(--label-3);font-size:var(--fs-callout);cursor:grab;touch-action:none;user-select:none;-webkit-user-select:none;
}
@media (hover:hover) and (pointer:fine){
  .routine-grip{display:flex}
  .routine-grip:hover{color:var(--label-2)}
}
.routine-list.is-reordering,.routine-list.is-reordering *{cursor:grabbing}
.thumb{width:50px;height:50px;border-radius:9px;object-fit:cover;background:#fff;flex:none}
/* exercise pictures are decoration inside tappable rows/cards: no save-image callout on
   a long press and no drag ghost when a scroll starts on the picture */
.thumb,.exmedia img,.exmedia video{-webkit-touch-callout:none;-webkit-user-drag:none;user-select:none;-webkit-user-select:none}
.thumb-x{
  display:flex;align-items:center;justify-content:center;font-size:1.3125rem;
  background:var(--surface-2);color:var(--label-2);
}
.item .tt{font-size:var(--fs-callout);font-weight:400;line-height:1.25;letter-spacing:-.009em}
/* A row's subtitle wherever it sits: outside an .item it had no rule and came out as a second
   17px title (Home's rest day, a past workout's sets, the exercise history). */
.ss{color:var(--label-2);font-size:var(--fs-footnote);margin-top:2px}
.item .ss{color:var(--label-2);font-size:var(--fs-footnote);margin-top:2px}
.item .grow{flex:1;min-width:0}
/* A row's opener as a real button (the routine editor's exercise name), so a row holding other
   buttons is no button itself. Reads as the plain text it replaced. */
.item .item-open{display:flex;flex-direction:column;justify-content:center;align-self:stretch;text-align:start}
.item .item-open>span{display:block}
.chev{color:var(--label);flex:none;font-size:var(--fs-subhead);--icon-stroke:2.4}
.tag{
  display:inline-flex;align-items:center;gap:3px;background:var(--surface-2);
  color:var(--label-2);border-radius:6px;padding:3px 7px;font-size:var(--fs-caption);
  font-weight:500;text-transform:capitalize;
}
.tag.acc{background:var(--acc-soft);color:var(--acc-ink)}
/* Left / Right on a per-side row: one width for both (#322). The two hidden words share the
   visible one's grid cell, so the pill is as wide as the longer word. */
.tag.sidepill{display:inline-grid;justify-items:center;flex:none}
.tag.sidepill>span,.tag.sidepill::before,.tag.sidepill::after{grid-area:1/1}
.tag.sidepill::before{content:attr(data-l);visibility:hidden}
.tag.sidepill::after{content:attr(data-r);visibility:hidden}
/* favourite marker (issue #6): a small yellow star glued to the exercise name — distinct from
   the accent "chosen" tag at the row's end, which means "already in a routine or the log" */
.fav-star{color:var(--gold-ink);font-size:var(--fs-caption);display:inline-block;margin-inline-end:5px;vertical-align:-1px}
.fav-btn{margin-top:-4px;flex:none}
/* One long word (a German custom name) wraps instead of pushing the star off the screen. */
.exdetail-name{min-width:0;overflow-wrap:anywhere}
.fav-btn.on{color:var(--gold-ink)}
/* Exercise cards (S.exerciseView 'cards', ExerciseViewToggle): the Library, the picker and the
   muscle explorer as a grid of pictures with the name underneath — two across on a phone, more
   as the page or sheet widens. The id-prefixed selectors outrank the desktop rules further down
   that make every #app list two columns and every sheet list one. The catalogue pictures are
   180px, which is why a card stays near that size instead of filling a phone's width. */
.list.ex-grid,#app .list.ex-grid,#modal-root .list.ex-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px}
.ex-grid .item{position:relative;flex-direction:column;align-items:stretch;gap:8px;padding:8px}
.ex-grid .item .thumb{width:100%;height:auto;aspect-ratio:1;border-radius:12px}
.ex-grid .item .thumb-x{font-size:2.25rem}
.ex-grid .item .tt{font-size:var(--fs-subhead)}
/* The badges ride on the picture's top corners and "+ Plan" spans the foot of the card. The
   picker's "+" carries an inline padding/margin that widens its hit area in a row; on a card it
   sits on the picture, so those give way here. */
.ex-grid .item>.tag{position:absolute;top:14px;inset-inline-start:14px}
.ex-grid .item:not(.ex-new)>.chev{position:absolute;top:14px;inset-inline-end:14px;width:32px;height:32px;margin:0 !important;padding:7px !important;border-radius:50%;background:var(--surface)}
.ex-grid .item>.btn{width:100%}
/* "Create your own exercise" stays a row across the top of the grid */
.ex-grid .item.ex-new{grid-column:1/-1;flex-direction:row;align-items:center;gap:12px;padding:10px 12px}
.ex-grid .item.ex-new .thumb{width:50px;height:50px;border-radius:9px}
.ex-grid .item.ex-new .thumb-x{font-size:1.3125rem}
/* The list/cards button (ExerciseViewToggle) at the end of the search field, as tall as it and
   dressed like it; pressed while the cards are on. */
.search-row{display:flex;gap:8px}
.search-row>.search{flex:1;min-width:0}
.search-row>.ex-view-btn{width:46px;height:auto;border-radius:10px;background:var(--surface-2);font-size:var(--fs-title3)}
:root[data-theme="light"] .search-row>.ex-view-btn{background:rgba(118,118,128,.12)}
.search-row>.ex-view-btn.on,:root[data-theme="light"] .search-row>.ex-view-btn.on{background:var(--acc-soft);color:var(--acc-ink)}

/* ---------------------------------------------------------------- chips -- */
.chips{
  display:flex;gap:7px;overflow-x:auto;padding:4px 4px 6px;   /* room for a chip's focus outline inside a sheet (#162) */
  scrollbar-width:none;
}
.chips::-webkit-scrollbar{display:none}
/* horizontal strips: keep a sideways overscroll from chaining to the page and leave a
   margin when a chip is scrolled into view. */
.chips,.hm-wrap{overscroll-behavior-x:contain;scroll-padding-inline:16px}
/* EVERY sideways strip in the app, in one place (src/strips.test.js fails a new overflow-x:auto
   rule that is not listed here). overflow-x:auto quietly makes overflow-y auto as well, so a
   strip whose children poke out a few pixels (a chip's 44 pt hit area, a focus ring) became a
   vertical scroller too: on iOS a vertical swipe on it dragged the strip down with the finger
   instead of scrolling the page (Settings > Live widget's moments, 1.4.5 TestFlight 67; the chip
   rows before that). So a strip never scrolls vertically (overflow-y:hidden), keeps its sideways
   overscroll to itself, and leaves both pan axes to the browser: a sideways swipe scrolls the
   strip, a vertical one that starts on it scrolls the page (pan-x alone used to swallow that). */
.chips,.seg.seg-scroll,.fv-strip,.pc-picks,.sharew-pick,.ci-rail,.tr-controls .tr-chips,.hm-wrap,.pcard-tabs,.chips-row{
  overflow-y:hidden;overscroll-behavior-x:contain;overscroll-behavior-y:auto;touch-action:pan-x pan-y}
:is(.chips,.seg.seg-scroll,.fv-strip,.pc-picks,.sharew-pick,.ci-rail,.tr-chips,.pcard-tabs,.chips-row) :is(.chip,button)::before{top:0;bottom:0}
/* The chip hit-area (.chip::before, inset:-6px) must not poke out of the strip vertically:
   overflow-x:auto makes overflow-y auto as well, and that 6px of positioned overflow gave
   the 32px row a 36px scroll height — a diagonal swipe, wheel or drag then scrolled the
   whole row up by 4px and left it there. Vertical slop is clipped by the strip anyway. */
.chips .chip::before{top:0;bottom:0}
/* A row of a few chips that never scrolls (the weigh-in nudges): no strip to poke out of, so each
   chip gets the full 44 pt tap height, and they wrap rather than run off a narrow screen. */
.chips.fit{overflow:visible;flex-wrap:wrap}
.chips.fit .chip::before{top:-7px;bottom:-7px}
.chip{
  flex:none;padding:6px 13px;border-radius:99px;background:var(--surface);
  font-size:.875rem;font-weight:400;color:var(--label);text-transform:capitalize;
  letter-spacing:-.006em;transition:background var(--fast),color var(--fast),transform var(--fast) var(--ease);
}
.chip:active{transform:scale(var(--press-scale))}
.chip.on{background:var(--acc);color:var(--on-acc);font-weight:500}
.chip.on .dim{color:color-mix(in srgb,var(--on-acc) 62%,transparent)}
@supports not (color: color-mix(in srgb, red 50%, blue)){.chip.on .dim{color:var(--on-acc)}}
/* A chip with an icon in front (the day note's Sick / Travelling / …): the icon is a block, so
   without this the label wrapped under it and every chip became a two-line button. One line
   each; a row wider than the sheet scrolls sideways like every .chips strip. */
.chip.ichip{display:inline-flex;align-items:center;gap:6px;white-space:nowrap}
/* The Library's one filter row (P7): a chosen chip is a neutral fill, --label on --surface-3, so
   the accent is not spent on chrome three times before the first exercise. */
.lib-filters{margin-bottom:10px}
.lib-filters .chip.on{background:var(--surface-3);color:var(--label)}
.lib-filters .chip.ichip .icn{font-size:var(--fs-caption);--icon-stroke:2.2}
.lib-filters .chip.on .icn{color:var(--label-2)}
.lib-fbtn .icn{font-size:var(--fs-subhead)!important;--icon-stroke:1.9!important}
.lib-fn{min-width:18px;height:18px;padding:0 5px;border-radius:9px;background:var(--label);color:var(--bg);font-size:var(--fs-caption);font-weight:600;display:inline-grid;place-items:center;font-variant-numeric:tabular-nums}
.chips.wrap{flex-wrap:wrap;overflow:visible;touch-action:auto}
.lib-fsheet .chip.on{background:var(--surface-3);color:var(--label)}
/* the row's "add to my plan": a quiet trailing icon button instead of a tinted "+ Plan" on every row */
.item .lib-add{width:32px;height:32px;font-size:var(--fs-subhead);background:var(--surface-2);color:var(--label-2)}
.chip .qstate{text-transform:none}
/* On a phone these rows scroll by swipe. On a pointer device lib/hchips.js lets you
   click-drag anywhere on the row to pull it along; a grab cursor on rows that actually
   overflow (data-xscroll, set by hchips.js on hover) is the hint. */
@media (hover:hover) and (pointer:fine){
  .chips[data-xscroll]{cursor:grab}
}
/* while a drag is in flight: no text selection, grabbing cursor everywhere (the `*` rule
   outweighs button{cursor:pointer} so it holds even over a chip) */
body.chips-dragging{cursor:grabbing;user-select:none;-webkit-user-select:none}
body.chips-dragging *{cursor:inherit}

/* =========================== CONTROLS ==================================== */

/* --- text field --- */
.field,.input{
  width:100%;background:var(--surface);border:none;border-radius:var(--r);
  padding:13px 15px;font-size:var(--fs-body);letter-spacing:-.012em;outline:none;
  transition:box-shadow var(--fast);
}
.field::placeholder,.input::placeholder{color:var(--label-3)}
/* The two search boxes sit on a grey fill, where --label-3 is 2.6:1 (dark) and 1.7:1 (light); a placeholder is text */
.search .input::placeholder,.searchf .field::placeholder{color:var(--label-2)}
:root[data-theme="light"] .search .input::placeholder,:root[data-theme="light"] .searchf .field::placeholder{color:rgba(60,60,67,.8)}
.field:focus,.input:focus{box-shadow:inset 0 0 0 2px var(--acc)}
.field.area,textarea.input{min-height:92px;resize:vertical;line-height:1.42}
.measure-date{display:block;margin-bottom:14px}
.measure-date>span,.measure-field>span:first-child{display:block;color:var(--label-2);font-size:var(--fs-footnote);margin:0 2px 6px}
.measure-date .field{background:var(--surface-2)}
/* The weigh-in sheet's date and time side by side (#859); the list's rows open a weigh-in to edit. */
.bw-when{gap:10px;align-items:stretch;margin-bottom:14px}
.bw-when>.measure-date{flex:1;min-width:0;margin-bottom:0}
.bw-when>.bw-time{flex:0 0 auto;display:flex;flex-direction:column}
.bw-time .timef{display:flex;flex:1;min-height:44px;width:100%;box-sizing:border-box;background:var(--surface-2)}
.bw-row{padding:9px 2px;border-bottom:1px solid var(--sep)}
.bw-row.bw-sub{padding-inline-start:14px}
.bw-when-btn{background:none;border:0;padding:4px 0;font:inherit;color:inherit;text-align:start;cursor:pointer;display:inline-flex;align-items:center;gap:6px;min-width:0}
.bw-src{font-size:var(--fs-caption2);color:var(--pink)}
.bw-day{padding:10px 2px 2px}
.measure-form{display:grid;grid-template-columns:1fr 1fr;gap:11px 10px}
.measure-field{min-width:0}
.measure-input{height:47px;background:var(--surface-2);border-radius:var(--r);display:flex;align-items:center;padding:0 12px;gap:6px}
.measure-input .num{width:100%;min-width:0;background:transparent;border:0;outline:none;font-size:1.125rem;font-weight:500;color:var(--label);padding:0}
.measure-input i{font-style:normal;color:var(--label-3);font-size:var(--fs-footnote)}
.measure-options{margin:12px 0 16px}
.measure-select{margin-bottom:10px;background:var(--surface-2)}
.measure-preview{display:flex;flex-wrap:wrap;gap:6px 12px;margin-top:11px;padding-top:10px;border-top:1px solid var(--sep);font-size:var(--fs-caption);color:var(--label-2)}
.measure-preview b{color:var(--label);font-weight:500}
/* Body composition from the health hub (components/HealthBodyCard.jsx): two tiles a row. */
.hc-body{margin-top:12px}
.hc-body-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px 10px;margin-top:10px}
.hc-body-cell{min-width:0;display:flex;flex-direction:column;gap:2px}
.hc-body-k{font-size:var(--fs-caption);color:var(--label-2);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.hc-body-cell b{font-size:var(--fs-title3);font-weight:600;font-variant-numeric:tabular-nums;color:var(--label)}
.hc-body-cell b i{font-style:normal;font-weight:400;font-size:var(--fs-footnote);color:var(--label-3)}
.hc-body-s{font-size:var(--fs-caption);color:var(--label-3)}
/* Daily form (v1.4.5, gm-insights): the check-in sheet before a workout (components/DailyCheckin.jsx)
   and the card in Stats (components/DailyFormCard.jsx). The scale is five equal pips in a tone-step
   track; the chosen one takes the accent. No borders, the surfaces step in tone. */
.dfc-sub{margin:-2px 0 14px;line-height:1.45}
.dfc-row{margin-bottom:12px}
.dfc-q{display:flex;align-items:center;gap:8px;font-size:var(--fs-subhead);font-weight:600;color:var(--label);margin-bottom:6px}
.dfc-q .ico,.dfc-q svg{width:18px;height:18px;color:var(--label-2)}
.dfc-scale{display:grid;grid-template-columns:repeat(5,1fr);gap:4px;background:var(--surface-2);border-radius:12px;padding:3px}
.dfc-pip{min-height:44px;border:0;border-radius:9px;background:transparent;color:var(--label-2);font:inherit;font-size:var(--fs-body);font-weight:600;font-variant-numeric:tabular-nums;cursor:pointer;
  transition:background-color var(--fast,160ms) var(--ease,ease-out),color var(--fast,160ms) var(--ease,ease-out),transform 120ms ease-out;touch-action:manipulation}
.dfc-pip:active{transform:scale(.95)}
.dfc-pip.on{background:var(--acc);color:var(--on-acc)}
.dfc-pip:focus-visible{outline:2px solid var(--acc);outline-offset:2px}
.dfc-ends{display:flex;justify-content:space-between;gap:12px;margin-top:4px;font-size:var(--fs-caption);color:var(--label-2)}
.dfc-ends span:last-child{text-align:end}
.dfc-hint{margin:-6px 0 12px}
.dfc-light{background:var(--surface-2);border-radius:var(--r);padding:12px 14px;margin:4px 0 14px;display:flex;flex-direction:column;gap:8px}
.dfc-light .seg-inline{margin-inline-start:0;width:100%}
.dfc-light-t{font-weight:600;color:var(--label)}
.dform-card .dfc-vitals{display:grid;grid-template-columns:1fr 1fr;gap:12px 10px;margin-top:12px}
.dfc-vital{min-width:0;display:flex;flex-direction:column;gap:2px}
.dfc-vital-k{font-size:var(--fs-caption);color:var(--label-2);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.dfc-vital b{font-size:var(--fs-title3);font-weight:600;font-variant-numeric:tabular-nums;color:var(--label)}
.dfc-vital b i{font-style:normal;font-weight:400;font-size:var(--fs-footnote);color:var(--label-2)}
.dfc-vital-s{font-size:var(--fs-caption);color:var(--label-2)}
.dfc-src{margin-top:8px}
.dfc-ins{display:flex;flex-direction:column;margin-top:12px;background:var(--surface-2);border-radius:var(--r);overflow:hidden}
.dfc-in{display:flex;align-items:center;gap:12px;padding:11px 14px}
.dfc-in+.dfc-in{box-shadow:inset 0 .5px 0 var(--sep)}
.dfc-in-m{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
.dfc-in-t{font-size:var(--fs-subhead);color:var(--label);font-weight:500}
.dfc-in-s{font-size:var(--fs-caption);color:var(--label-2)}
.dfc-in-v{flex:none;font-size:var(--fs-title3);font-weight:600;font-variant-numeric:tabular-nums;color:var(--label)}
.dfc-in-v.up{color:var(--green-ink)}
.dfc-note{margin-top:10px;line-height:1.45}
@media (prefers-reduced-motion:reduce){.dfc-pip{transition:background-color 120ms ease,color 120ms ease}.dfc-pip:active{transform:none}}
.exnote{
  background:var(--surface);border-radius:var(--r);padding:13px 15px;
  line-height:1.45;white-space:pre-wrap;font-size:var(--fs-subhead);margin-bottom:10px;color:var(--label-2);
}

/* --- search field --- */
.searchf{position:relative;display:flex;align-items:center}
.searchf .lead{
  position:absolute;inset-inline-start:11px;font-size:var(--fs-callout);color:var(--label-3);
  pointer-events:none;--icon-stroke:2.1;z-index:1;
}
.searchf .field{padding-inline-start:35px;padding-inline-end:36px;background:var(--surface-2);border-radius:10px}
:root[data-theme="light"] .searchf .field{background:rgba(118,118,128,.12)}
.searchf .clear{
  position:absolute;inset-inline-end:8px;width:22px;height:22px;border-radius:50%;
  background:var(--label-3);color:var(--bg);display:flex;align-items:center;
  justify-content:center;font-size:var(--fs-caption2);--icon-stroke:3;
}
/* legacy .search wrapper */
.search{position:relative}
.search .input{padding-inline-start:35px;background:var(--surface-2);border-radius:10px}
:root[data-theme="light"] .search .input{background:rgba(118,118,128,.12)}
.search>svg{
  position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);z-index:1;
  width:16px;height:16px;stroke:var(--label-3);fill:none;stroke-width:2.1;stroke-linecap:round;
}
/* The live result count (Library and the exercise picker, from GitLab !31): a pill at the end
   of the field while a search or filter narrows the list. The field makes room for it only while
   it is there, so a long placeholder is not cut short for nothing. */
.search.has-count .input{padding-inline-end:62px}
.search .search-count{
  position:absolute;inset-inline-end:9px;top:50%;transform:translateY(-50%);
  font-size:var(--fs-caption);font-weight:600;line-height:1.4;color:var(--label-2);
  background:var(--surface-3);padding:2px 8px;border-radius:99px;
  font-variant-numeric:tabular-nums;pointer-events:none;user-select:none;
}
/* The × that empties the search (Library and the exercise picker), the same round button as
   SearchField's, at the end of the field; the count moves in beside it while both show. */
.search .clear{
  position:absolute;inset-inline-end:8px;top:50%;transform:translateY(-50%);z-index:1;
  width:22px;height:22px;border-radius:50%;
  background:var(--label-3);color:var(--bg);display:flex;align-items:center;
  justify-content:center;font-size:var(--fs-caption2);--icon-stroke:3;
}
.search.has-clear .input{padding-inline-end:36px}
.search.has-count.has-clear .input{padding-inline-end:90px}
.search.has-clear .search-count{inset-inline-end:36px}

/* --- switch --- */
.sw{
  width:51px;height:31px;border-radius:99px;background:var(--surface-3);
  flex:none;padding:2px;display:flex;align-items:center;
  transition:background var(--med) var(--ease);
}
.sw .knob{
  width:27px;height:27px;border-radius:50%;background:#fff;
  box-shadow:0 3px 8px rgba(0,0,0,.15),0 1px 1px rgba(0,0,0,.16);
  transition:transform var(--med) var(--ease),width var(--fast) var(--ease);
}
.sw.on{background:var(--acc)}
/* On an accent nearly as light as the knob (an own white or pale yellow, the gold preset) the
   knob gets a hairline ring so it does not vanish into the track. lib/accent.js sets --knob-ring
   for an own colour; it is transparent everywhere else. */
.sw.on .knob{box-shadow:0 0 0 1px var(--knob-ring,transparent),0 3px 8px rgba(0,0,0,.15),0 1px 1px rgba(0,0,0,.16)}
.sw.on .knob{transform:translateX(20px)}
.sw:active .knob{width:31px}
.sw.on:active .knob{transform:translateX(16px)}
.sw:disabled{opacity:.4}

/* --- segmented control --- */
/* flex, not grid: an absolutely-positioned child of a GRID container is placed
   into a grid area, so the sliding thumb resolved top/bottom against the wrong
   box and overflowed the track. A flex container leaves abspos children on the
   padding box, which is what the thumb needs. */
.seg{
  position:relative;display:flex;
  background:var(--surface-3);border-radius:9px;padding:2px;isolation:isolate;
}
.seg>button{flex:1 1 0;min-width:0}
:root[data-theme="light"] .seg{background:rgba(118,118,128,.12)}
.seg-sel{
  position:absolute;z-index:0;top:2px;bottom:2px;inset-inline-start:2px;
  width:calc((100% - 4px)/var(--n));
  transform:translateX(calc(100% * var(--i)));
  background:var(--surface);border-radius:7px;
  box-shadow:0 3px 8px rgba(0,0,0,.12),0 1px 1px rgba(0,0,0,.06);
  transition:transform var(--med) var(--ease);
}
:root[data-theme="light"] .seg-sel{background:#fff}
/* Dark: the chosen segment is raised, a step lighter than its track, as on the iPhone. It used to
   be --surface on a --surface-3 track, darker than the track, so the choice read as a dent pressed
   into the control rather than the piece standing on it (design review 1.4.5). */
:root:not([data-theme="light"]) .seg{background:rgba(118,118,128,.24)}
:root:not([data-theme="light"]) .seg-sel{background:#636366;box-shadow:0 3px 8px rgba(0,0,0,.24),0 1px 1px rgba(0,0,0,.12)}
.seg button{
  position:relative;z-index:1;padding:6px 8px;font-size:.875rem;font-weight:500;
  letter-spacing:-.006em;color:var(--label);display:flex;align-items:center;
  justify-content:center;gap:5px;min-height:32px;transition:opacity var(--fast),transform var(--fast) var(--ease);
}
.seg button .icn{font-size:var(--fs-callout)}
.seg button:not(.on){color:var(--label-2);font-weight:400}
.seg button:active{transform:scale(var(--press-scale))}
/* sitting in a list row: shrink to content instead of filling the row. The control never
   shrinks below its labels, so a row whose title and control do not both fit — most translated
   packs at 390px: "Übungs-Animationen" against "Voll · Klein · Aus" — wraps the control onto its
   own line under the title instead of painting it over the title. */
.seg-inline{flex:none;min-width:132px;max-width:100%;margin-inline-start:auto}
.lrow:has(.seg-inline){flex-wrap:wrap}
.lrow:has(.seg-inline) .lrow-m{min-width:min(150px,100%)}
.seg-range{margin-bottom:10px}
/* More choices than a phone row holds (Stats → Exercise progress can offer five): each segment as
   wide as its label, the row scrolling sideways inside its track, the chosen one lifted in place.
   Squeezed into fifths, "Top set" broke onto two lines and "Bodyweight" ran out of the track.
   Where the row does fit, the segments still share it out evenly (design review 1.4.5). */
.seg.seg-scroll{overflow-x:auto;scrollbar-width:none}
.seg.seg-scroll::-webkit-scrollbar{display:none}
.seg.seg-scroll>button{flex:1 0 auto;padding-inline:12px;white-space:nowrap;border-radius:7px;transition:background var(--fast),opacity var(--fast)}
.seg.seg-scroll>.seg-sel{display:none}
.seg.seg-scroll>button.on{background:var(--surface);box-shadow:0 3px 8px rgba(0,0,0,.12),0 1px 1px rgba(0,0,0,.06)}
:root[data-theme="light"] .seg.seg-scroll>button.on{background:#fff}
:root:not([data-theme="light"]) .seg.seg-scroll>button.on{background:#636366}
/* Every segment as wide as the widest label (QA 10-05: with flex:1 1 0 the track was sized by the
   labels' sum but split evenly, so "Compact" / "Versteckt" got less than its own width and
   touched the segment's edge). A grid of equal 1fr columns sizes each to the widest one, so the
   thumb (100%/n) still lines up; the sliding thumb is absolutely positioned with no grid
   placement, so its box is the track's padding box, as in the flex version. */
.seg-inline{display:grid;grid-auto-flow:column;grid-auto-columns:1fr}
.seg-inline button{padding:5px 12px;font-size:var(--fs-footnote);min-height:28px}
.seg-inline button span{white-space:nowrap}
.seg-inline button .icn{font-size:.875rem}

/* native time input, restyled to sit in a row like a value label */
.timef{
  background:var(--surface-2);border:none;border-radius:8px;padding:6px 10px;
  font-size:var(--fs-callout);color:var(--label);outline:none;font-variant-numeric:tabular-nums;
  min-width:0;max-width:100%;
}
/* A date or time field is as wide as the browser draws it and will not give way, and neither will
   the title beside it once that is down to its longest word: the Polish "Godzina rozpoczęcia" plus
   the clock leaves a 320px row 17px short, and the field then hangs over the edge of the card with
   its picker icon. Such a row wraps the field onto a line of its own under the title instead, still
   flush right — the same way a row carrying an inline segmented control does. */
.lrow:has(.timef){flex-wrap:wrap}
.lrow>.timef{margin-inline-start:auto}
.timef::-webkit-calendar-picker-indicator{filter:invert(.5)}
:root[data-theme="light"] .timef::-webkit-calendar-picker-indicator{filter:none}

/* --- stepper --- */
.stp-w{display:flex;flex-direction:column;gap:6px;min-width:0}
.stp-l{font-size:var(--fs-footnote);color:var(--label-2);text-align:center}
.stp{
  display:flex;align-items:center;background:var(--surface-2);
  border-radius:10px;overflow:hidden;min-width:0;
}
.stp button{
  width:40px;height:44px;flex:none;color:var(--label);font-size:var(--fs-callout);
  display:flex;align-items:center;justify-content:center;
  transition:background var(--fast),transform var(--fast) var(--ease);--icon-stroke:2.2;
}
.stp button:active{transform:scale(var(--press-scale-sm))}
.stp button:focus-visible{outline-offset:-2px}   /* .stp clips, so an outside ring was cut off */
.stp .val{
  flex:1;min-width:0;display:flex;align-items:baseline;justify-content:center;gap:3px;padding:0 2px;
  align-self:stretch;
}
.stp .num:focus-visible{outline:2px solid var(--acc-ink);outline-offset:-2px;border-radius:8px}
.stp .val i{font-style:normal;font-size:var(--fs-caption);color:var(--label-2);flex:none}
.stp .num{
  width:100%;min-width:0;text-align:center;background:none;border:none;outline:none;
  font-size:var(--fs-body);font-weight:500;letter-spacing:-.012em;padding:0;
  -moz-appearance:textfield;appearance:textfield;
  /* the field is the whole height of the stepper, not just its 18px text line, so a tap
     anywhere between the two buttons focuses it */
  height:100%;min-height:40px;cursor:text;
}
.stp .num::-webkit-inner-spin-button{display:none}
.stp.invalid{box-shadow:inset 0 0 0 1px var(--red)}

/* --- slider --- */
.sld{position:relative;height:32px;display:flex;align-items:center;cursor:pointer;touch-action:none}
.sld-track{
  position:absolute;inset-inline-start:0;inset-inline-end:0;height:6px;border-radius:99px;
  background:var(--surface-3);overflow:hidden;
}
.sld-fill{display:block;height:100%;background:var(--acc);border-radius:99px}
.sld-knob{
  position:absolute;width:26px;height:26px;border-radius:50%;background:#fff;
  transform:translateX(-50%);
  box-shadow:0 4px 10px rgba(0,0,0,.22),0 1px 2px rgba(0,0,0,.16);
  transition:transform var(--fast) var(--ease);
}
.sld.dragging .sld-knob{transform:translateX(-50%) scale(1.14)}

/* --- checkbox --- */
.chk,.ck{
  width:30px;height:30px;border-radius:50%;flex:none;position:relative;
  display:flex;align-items:center;justify-content:center;
  /* The ring is the screen's main control, so it gets the 3:1 a control needs: --label-4 was 1.5:1
     and vanished in a bright gym (design review 1.4.5). */
  background:none;box-shadow:inset 0 0 0 1.8px var(--grey);color:transparent;
  transition:background var(--fast),box-shadow var(--fast),color var(--fast),transform var(--fast);
}
.chk .icn{font-size:var(--fs-callout);--icon-stroke:2.6}
/* 30px is the right look next to a stepper but a poor target: extend the tap area to 44px
   without painting it; the left side stays shorter so a neighbouring button keeps its edge
   (set rows have an 8px gap, so they take the full 7px) */
.chk::before,.ck::before{content:'';position:absolute;inset:-7px -7px -7px -4px}
.setrow .chk::before{inset:-7px}
.chk.on{background:var(--acc);box-shadow:none;color:var(--on-acc)}
.chk:active,.ck:active{transform:scale(var(--press-scale-sm))}
.ck svg{
  width:16px;height:16px;stroke:transparent;fill:none;stroke-width:2.6;
  stroke-linecap:round;stroke-linejoin:round;transition:stroke var(--fast);
}
.ck.on{background:var(--acc);box-shadow:none}
.ck.on svg{stroke:var(--on-acc)}

/* ------------------------------------------------------------- workout --- */
/* Workout header. In list mode it is pinned: pulled up over #app's top padding so it sits flush
   with the screen edge from the first pixel, and given the page's own ground plus a light blur so
   the rows scrolling underneath read as underneath. The connection indicator, when there is
   one, sits over its top (--conn) and its content starts below it. */
/* Stats' sticky index (Stats.jsx StatsIndex, P5): the page ground with the bars' frost, edge to
   edge, held under the status bar; each part keeps its heading clear of it when jumped to. */
.stats-index{
  position:sticky;top:calc(var(--sat) + var(--conn));z-index:20;
  margin:-6px calc(-1 * var(--pad)) 10px;padding:6px var(--pad) 8px;
  background:var(--bg);background:color-mix(in srgb,var(--bg) 94%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px);
}
/* A jump to a part, and a control reached by Tab, stop clear of the sticky index. One root
   padding does both; a scroll-margin on the parts as well would add up to twice the gap. */
:root:has(.stats-index){scroll-padding-top:calc(var(--sat) + var(--conn) + 62px)}
.stats-sect+.stats-sect{margin-top:26px}
.stats-sect-h{font-size:var(--fs-title3);font-weight:700;letter-spacing:var(--ls-title);line-height:var(--lh-title);margin:0 2px 12px}
.whdr.stick{
  position:sticky;top:0;z-index:20;
  margin:calc(-1 * (var(--sat) + var(--conn) + 8px)) calc(-1 * var(--pad)) 6px;
  padding:calc(var(--sat) + var(--conn) + 8px) var(--pad) 0;
  background:var(--bg);background:color-mix(in srgb,var(--bg) 94%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px);
}
.whdr.stick .hdr{margin-bottom:12px}
.whdr.stick .wprog{margin-bottom:10px}
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){
  .whdr.stick{background:var(--bg)}
}
/* The workout's own header (v1.3.11): ⌄ (or the editor's ✕), the name with the clock and set
   count, ⋯, and a labelled Finish pill. The name block takes what is left and truncates; the pill
   never shrinks. */
.hdr.whdr-bar{align-items:center;gap:8px;margin:4px 0 12px}
.whdr-mid{flex:1;min-width:0;text-align:center}
.whdr-name{font-weight:600;font-size:var(--fs-callout);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
/* The clock and set count may take a second line: in ru/uk the count is the long half and a
   one-line ellipsis cut exactly the 0/19 the line is there for. */
.whdr-mid .sub{font-size:var(--fs-footnote);margin-top:1px;font-variant-numeric:tabular-nums;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;line-clamp:2;overflow:hidden;overflow-wrap:anywhere;text-wrap:balance}
/* The gym the session is at (#808): small, in the clock line, a tap switches it. */
.whdr-gym{display:inline-flex;align-items:center;gap:3px;font-size:var(--fs-caption);line-height:1.3;color:var(--label-2);background:none;border:0;padding:0;margin-top:1px;max-width:100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
button.whdr-gym{color:var(--acc-ink);cursor:pointer}
.whdr-gym .icon,.whdr-gym svg{width:13px;height:13px;flex:none}
.gym-of-list .icon,.gym-of-list svg{width:13px;height:13px;vertical-align:-2px}
.btn.pill.whdr-finish{width:auto;flex:none;padding:8px 16px;border-radius:99px;font-size:var(--fs-subhead);max-width:40%;position:relative}
.btn.pill.whdr-finish::before{content:'';position:absolute;inset:-4px 0}   /* 38px pill, 46px target; vertical only so the ⋯ button keeps its edge */
/* Animations set to Small: the picture beside the exercise name, with an expand badge. */
.wthumb{position:relative;flex:none;width:48px;height:48px;border-radius:10px;overflow:hidden;padding:0}
.wthumb .thumb{width:48px;height:48px;border-radius:10px}
.wthumb .thumb-x{background:var(--surface-3)}
/* The compact layout's still (1.4.5): smaller, a quiet glance at which machine it is. */
.wthumb.dense,.wthumb.dense .thumb{width:40px;height:40px;border-radius:9px}
.wthumb:active{transform:scale(var(--press-scale-sm))}
.wthumb-x{
  position:absolute;inset-inline-end:3px;bottom:3px;width:16px;height:16px;border-radius:5px;
  display:flex;align-items:center;justify-content:center;font-size:.625rem;
  background:rgba(0,0,0,.55);color:#fff;--icon-stroke:2.4;
}
.exhd{align-items:center}
.wprog{height:4px;background:var(--surface-2);border-radius:99px;overflow:hidden;margin-bottom:16px}
.wprog i{display:block;height:100%;background:var(--acc);border-radius:99px;transition:width var(--med) var(--ease)}
/* The bar with the session's volume at its end (#774): 12 px tall where the bar is 4, so it takes
   8 px less margin and the header keeps the exact height it has without it. */
.wprog-row{display:flex;align-items:center;gap:8px;height:12px;margin-bottom:8px}
/* The explorer's muscle groups (#900): the chevron says the chip opens into its muscles below. */
.mx-groups .chip{display:inline-flex;align-items:center;gap:4px}
.mx-groups .chip .mx-chev{display:inline-block;font-size:.78em;opacity:.7}
/* A paused workout (#976): one calm line under the header, the clock's own colour, and Resume. */
.wpause{display:flex;align-items:center;gap:12px;padding:12px 14px;margin:0 0 12px;border-radius:var(--r-card);
  background:var(--surface);background:color-mix(in srgb,var(--orange) 14%,var(--surface))}
.wpause-i{display:grid;place-items:center;width:32px;height:32px;flex:none;border-radius:99px;background:var(--orange);color:#000;font-size:var(--fs-subhead)}
.wpause-m{flex:1;min-width:0}
.wpause-t{font-weight:600}
.whdr-paused{color:var(--orange);font-weight:600}
.wprog-row .wprog,.whdr.stick .wprog-row .wprog{flex:1;min-width:0;margin-bottom:0}
.whdr.stick .wprog-row{margin-bottom:2px}
.wvol{flex:none;font-size:var(--fs-caption);line-height:12px;color:var(--label-2);font-variant-numeric:tabular-nums;white-space:nowrap}
.exmedia{position:relative;border-radius:var(--r-lg);overflow:hidden;background:#fff;margin-bottom:12px}
.exmedia img{width:100%;height:320px;object-fit:contain;display:block}
.exmedia .gifhint,.exmedia .giftoggle{
  position:absolute;bottom:9px;display:inline-flex;align-items:center;gap:4px;
  background:rgba(0,0,0,.45);color:#fff;border-radius:99px;padding:5px 11px;
  font-size:var(--fs-caption);font-weight:500;
  -webkit-backdrop-filter:blur(12px);backdrop-filter:blur(12px);
}
.exmedia .gifhint{inset-inline-end:9px}
.exmedia .giftoggle{inset-inline-start:9px}
.exmedia .gifhint .icn,.exmedia .giftoggle .icn{font-size:var(--fs-footnote)}
/* your own photo or video on a built-in exercise (lib/ex-media.js): the switch to the animation
   sits top-end on the picture, clear of the play hint and the minimize toggle at the bottom */
.own-wrap{position:relative}
.own-wrap .own-flip{
  position:absolute;top:9px;inset-inline-end:9px;z-index:2;display:inline-flex;align-items:center;gap:4px;
  min-height:32px;background:rgba(0,0,0,.62);color:#fff;border:none;border-radius:99px;padding:5px 11px;
  font-size:var(--fs-caption);font-weight:500;cursor:pointer;
  transition:transform var(--fast),background var(--fast);
}
.own-wrap .own-flip:active{transform:scale(.96);background:rgba(0,0,0,.6)}
.own-wrap .own-flip .icn{font-size:var(--fs-footnote)}
.own-media{margin-top:4px}
/* superset: both exercises are on screen together, so the animations have to give way —
   at 180px you had to scroll a full screen between two exercises done back-to-back */
.exmedia.compact img{height:120px}
.exmedia.mini img{height:84px}
/* both the animation and the still failed to load: a neutral tile instead of the browser's
   broken-image glyph; same heights as the picture so the card does not jump. tap retries. */
.exmedia.broken{background:var(--surface-2)}
.exmedia-x{width:100%;height:320px;display:flex;align-items:center;justify-content:center;color:var(--label-3);font-size:2.125rem}
.exmedia.compact .exmedia-x{height:120px}
.exmedia.mini .exmedia-x{height:84px}
/* a custom exercise's own video (components/CustomMedia.jsx): the same box as a picture, on black
   so a clip that does not fill it is letterboxed like any player */
.exmedia video{width:100%;height:320px;object-fit:contain;display:block;background:#000}
.exmedia.compact video{height:120px}
.exmedia.mini video{height:84px}
.exmedia:has(> video){background:#000}
/* a catalogue animation: drawn on white, like the stills next to it */
.exmedia video.catvid,.exmedia:has(> video.catvid){background:#fff}

/* the link to a video or a guide (#246): a quiet action tile under the picture, or in its place.
   A <button>, so the reset of the browser's button look comes first. */
.exlink-card{
  display:flex;align-items:center;gap:12px;width:100%;text-align:start;font:inherit;border:0;
  background:var(--surface);border-radius:var(--r-card);
  padding:10px 14px;margin-bottom:12px;
  cursor:pointer;color:var(--label);
  transition:background var(--fast),transform var(--fast);
  user-select:none;-webkit-user-select:none;
}
.exlink-card:active{background:var(--press-fill)}
.exlink-icon{
  width:34px;height:34px;border-radius:9px;
  display:flex;align-items:center;justify-content:center;
  background:var(--surface-2);color:var(--label);font-size:1.125rem;flex:none;
}
.exlink-meta{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
.exlink-title{
  font-size:var(--fs-subhead);font-weight:500;color:var(--label);line-height:1.25;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
/* a host name reads left to right in every language; text-align keeps it on the reading side */
.exlink-sub{
  font-size:var(--fs-caption);color:var(--label-2);line-height:1.2;text-align:start;unicode-bidi:plaintext;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.exlink-arr{color:var(--label-3);font-size:.875rem;flex:none}
.exlink-card.mini{padding:6px 12px;gap:10px}
.exlink-card.mini .exlink-icon{width:28px;height:28px;font-size:var(--fs-subhead);border-radius:7px}
.exlink-card.mini .exlink-title{font-size:var(--fs-footnote)}

/* the editor's field (components/CustomMediaField.jsx): the row, a 36px thumb of the draft, the
   buttons beside it, the notes under it and the link input */
.cmf{margin-top:8px}
.cmf .lrow{padding-inline:4px}
.cmf-act{display:flex;align-items:center;gap:6px;flex:none}
.cmf-thumb .thumb{width:36px;height:36px;border-radius:8px}
.cmf-thumb .thumb-x{font-size:var(--fs-callout)}
.cmf-sub{display:inline-flex;align-items:center;gap:4px}
.cmf-sub .icn{font-size:var(--fs-footnote)}
.cmf-note{margin:0 4px 6px;line-height:1.35}
.cmf-link{margin-top:4px}
/* A logged workout's photos and videos (WorkoutMedia.jsx): a grid of posters with an Add tile,
   and the full-screen viewer they open in. Logical properties only, so RTL mirrors by itself. */
.wmedia{margin:4px 0 12px}
.wmedia-h{margin:0 0 6px}
.wmedia-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(72px,1fr));gap:8px}
.wmedia-item,.wmedia-add{
  position:relative;aspect-ratio:1;border:0;padding:0;border-radius:10px;overflow:hidden;
  background:var(--surface-2);color:var(--label-2);cursor:pointer;font:inherit;
}
.wmedia-item .thumb{width:100%;height:100%;border-radius:0;display:block}
.wmedia-item .thumb-x{font-size:var(--fs-title2)}
.wmedia-kind{
  position:absolute;inset-inline-end:5px;bottom:5px;width:22px;height:22px;border-radius:99px;
  display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,.55);color:#fff;font-size:var(--fs-caption);
}
.wmedia-add{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;
  color:var(--acc-ink);font-size:var(--fs-caption2);line-height:1.2;text-align:center;padding:6px;
  border:1.5px dashed var(--sep)}
.wmedia-add .icn{font-size:var(--fs-title3)}
.wmedia-add:disabled{opacity:.5;cursor:default}
.wmedia-note{margin:6px 2px 0;line-height:1.35}
.wrow-media{display:inline-flex;align-items:center;gap:3px;font-size:var(--fs-caption);color:var(--label-2);flex:none}
/* A set's own form video (SetVideo.jsx): the film sheet, the badge under a set row, the player
   (inline under the row, or in a sheet), an exercise's strip of videos and two dates side by side. */
.fv-film{display:flex;flex-direction:column;gap:8px}
.fv-note{margin:10px 2px 0;line-height:1.35}
.fv-private{display:flex;gap:6px;align-items:flex-start}
.fv-private .icn{flex:none;margin-top:2px}
.fv-badge{
  display:inline-flex;align-items:center;gap:5px;margin-block:2px 4px;margin-inline-start:32px;
  border:0;border-radius:99px;padding:3px 10px;font:inherit;font-size:var(--fs-caption);font-weight:500;cursor:pointer;
  background:var(--surface-2);background:color-mix(in srgb,var(--acc) 14%,var(--surface-2));color:var(--acc-ink);
}
.fv-badge .icn{font-size:var(--fs-caption)}
.fv-badge.on{background:var(--acc);color:var(--on-acc)}
.fv-badge.on .dim{color:inherit;opacity:.75}
.fv-inline{margin:2px 0 8px}
.fv-player{display:flex;flex-direction:column;gap:6px}
.fv-stage{--fv-h:62vh;position:relative;background:#000;border-radius:12px;overflow:hidden;aspect-ratio:3/4;
  width:min(100%,calc(var(--fv-h) * var(--fv-r,.75)));align-self:center;margin-inline:auto;display:flex;align-items:center;justify-content:center}
.fv-player.compact .fv-stage{--fv-h:46vh}
.fv-stage video,.fv-stage img{width:100%;height:100%;object-fit:contain;display:block;background:#000}
.fv-x{color:#fff;opacity:.5;font-size:1.75rem}
.fv-msg{position:absolute;inset-inline:12px;bottom:12px;text-align:center;color:#fff;font-size:var(--fs-footnote);
  background:rgba(0,0,0,.55);border-radius:10px;padding:6px 10px}
.fv-msg:empty{display:none}
.fv-bar{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.fv-speed{display:inline-flex;gap:4px}
.fv-speed .chip{padding:4px 10px;font-variant-numeric:tabular-nums}
.fv-ask{display:flex;align-items:center;gap:8px;flex-wrap:wrap;font-size:.875rem}
.fv-ask>span{flex:1;min-width:140px;font-weight:600}
.fv-section{margin-top:4px}
.fv-strip{display:flex;gap:8px;overflow-x:auto;padding-bottom:4px;scroll-snap-type:x proximity;overscroll-behavior-x:contain}
.fv-strip::-webkit-scrollbar{display:none}
.fv-tile{flex:none;width:92px;border:0;padding:0;background:none;font:inherit;color:inherit;text-align:start;cursor:pointer;scroll-snap-align:start;border-radius:10px}
.fv-thumb{position:relative;display:block;width:92px;height:122px;border-radius:10px;overflow:hidden;background:var(--surface-2)}
.fv-thumb .thumb{width:100%;height:100%;border-radius:0;display:block;object-fit:cover}
.fv-date{display:block;font-size:var(--fs-caption);font-weight:600;margin-top:4px}
.fv-set{display:block;font-size:var(--fs-caption2);color:var(--label-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.fv-pick{gap:8px;margin-top:8px;flex-wrap:wrap;align-items:center}
.fv-compare{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px}
.fv-side{margin:0;min-width:0}
.fv-side .fv-stage{--fv-h:52vh}
.fv-side figcaption{display:flex;flex-direction:column;font-size:var(--fs-caption);margin-top:4px;min-width:0}
.fv-side figcaption .dim{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

.pp-selected{outline:3px solid var(--acc);outline-offset:-3px}
.pp-check{
  position:absolute;inset-inline-end:5px;top:5px;width:20px;height:20px;border-radius:99px;
  display:flex;align-items:center;justify-content:center;background:var(--acc);color:var(--on-acc);font-size:var(--fs-caption2);
}
.pp-cta{position:sticky;bottom:calc(var(--sab) + 10px);display:flex;justify-content:center;margin-top:14px}
.pp-compare{position:relative;flex:1;min-height:0;overflow:hidden;background:#000;touch-action:none}
.pp-img{
  position:absolute;inset:0;width:100%;height:100%;object-fit:contain;background:#000;
  -webkit-user-select:none;user-select:none;
}
.pp-handle{
  position:absolute;inset-block:0;transform:translateX(-50%);width:0;
  display:flex;align-items:center;justify-content:center;pointer-events:none;
}
.pp-handle::before{content:'';position:absolute;inset-block:0;width:2px;background:#fff;box-shadow:0 0 0 1px rgba(0,0,0,.3)}
.pp-grip{flex:none;width:36px;height:36px;border-radius:99px;background:#fff;box-shadow:0 1px 6px rgba(0,0,0,.4)}
.pp-label{
  position:absolute;bottom:14px;font-size:var(--fs-caption);font-weight:600;color:#fff;
  background:rgba(0,0,0,.55);padding:4px 9px;border-radius:99px;pointer-events:none;
}
.pp-label-before{inset-inline-start:10px}
.pp-label-after{inset-inline-end:10px}
.wrow-media .icn{font-size:var(--fs-footnote)}
/* The progress-photo gallery (#949): two add buttons, a line on top, the photo-days chart and one
   grid cut into months, each photo with its date on it. */
.pp-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px}
.pp-actions .btn{min-width:0}
.pp-nudge{display:flex;align-items:center;gap:8px;margin:0 2px 14px;font-size:var(--fs-footnote);color:var(--label-2);line-height:var(--lh-small)}
.pp-nudge .icn{flex:none;color:var(--acc-ink)}
.pp-nudge.done{color:var(--label)}
.pp-activity{margin-bottom:18px}
.pp-month{margin-bottom:18px}
.pp-month .sec{margin:0 2px 8px}
.pp-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(96px,1fr));gap:6px}
.pp-tile{aspect-ratio:3/4;border-radius:12px;scroll-margin-block:96px;transition:transform var(--fast) var(--ease)}
.pp-tile:active{transform:scale(var(--press-scale-card))}
.pp-tile .thumb{object-fit:cover}
.pp-pill{
  position:absolute;font-size:var(--fs-caption2);font-weight:600;color:#fff;font-variant-numeric:tabular-nums;
  background:rgba(0,0,0,.55);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);
  padding:3px 8px;border-radius:99px;pointer-events:none;white-space:nowrap;line-height:1.3;
}
.pp-tile-date{inset-inline-start:5px;bottom:5px}
.pp-flash{animation:pp-flash .9s var(--ease)}
@keyframes pp-flash{0%,100%{box-shadow:0 0 0 0 transparent}30%{box-shadow:0 0 0 3px var(--acc)}}
.pp-check{font-variant-numeric:tabular-nums;font-weight:700;color:var(--on-acc)}
/* Adding photos, one at a time with each its own day (#940). */
.pp-preview{height:min(34vh,260px);border-radius:var(--r-lg);overflow:hidden;background:var(--surface-2);
  display:flex;align-items:center;justify-content:center;color:var(--label-3);font-size:1.75rem}
.pp-preview img{width:100%;height:100%;object-fit:contain;display:block}
.pp-step{display:flex;align-items:center;justify-content:center;gap:16px;margin-top:8px;font-variant-numeric:tabular-nums}
.pp-warn{color:var(--orange)}
.pp-redate{display:inline-flex;align-items:center;gap:6px;border:0;background:rgba(255,255,255,.12);color:#fff;
  font:inherit;font-size:.875rem;padding:6px 12px;border-radius:99px;cursor:pointer}
.pp-redate .icn{font-size:var(--fs-caption);opacity:.8}
/* The comparison (#950): cells of one shape in centred rows, or the slider; a photo can be dragged. */
.pcmp-stage{flex:1;min-height:0;display:flex;align-items:center;justify-content:center;padding:12px;overflow:hidden}
.pcmp-rows{display:flex;flex-direction:column;gap:6px;align-items:center}
.pcmp-row{display:flex;justify-content:center}
.pcmp-cell{position:relative;border-radius:12px;overflow:hidden;background:#1c1c1e;touch-action:none;cursor:grab}
.pcmp-cell:active{cursor:grabbing}
.pcmp-cell img{width:100%;height:100%;object-fit:cover;display:block;-webkit-user-select:none;user-select:none;pointer-events:none}
.pcmp-cell .pp-pill{inset-inline-start:8px;bottom:8px;font-size:var(--fs-caption)}
.pcmp-slider{flex:none;border-radius:16px}
.pcmp-slider .pp-img{object-fit:cover}
.pcmp-slider .pp-pill{bottom:12px;font-size:var(--fs-caption)}
.pcmp-slider:focus-visible{outline:2px solid var(--acc);outline-offset:3px}
.pcmp-foot{flex:none;padding:8px 16px 12px;display:flex;justify-content:center}
.pcmp-foot .seg{width:min(100%,320px)}
/* The camera (#951): the frame shown whole, the earlier photo laid exactly over it. */
.pc-stage{position:relative;flex:1;min-height:0;overflow:hidden;background:#000}
.pc-video,.pc-shot{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;display:block}
.pc-video.mirror{transform:scaleX(-1)}
.pc-ghost{position:absolute;object-fit:cover;pointer-events:none;-webkit-user-select:none;user-select:none;transition:opacity var(--fast) linear}
.pc-wait{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.7);font-size:var(--fs-footnote)}
.pc-msg{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;padding:24px;text-align:center}
.pc-msg>.icn{font-size:2.125rem;opacity:.6}
.pc-msg p{margin:0;max-width:30ch;line-height:var(--lh-small);color:rgba(255,255,255,.85)}
.pc-controls{flex:none;padding:10px 16px 14px;display:flex;flex-direction:column;gap:10px}
.pc-review{flex-direction:row}
.pc-review .btn{flex:1}
.pc-dark{color:#fff;background:rgba(255,255,255,.12)}
.pc-row{display:grid;grid-template-columns:1fr auto 1fr;align-items:center}
.pc-side{justify-self:start;display:inline-flex;align-items:center;gap:6px;border:0;border-radius:99px;padding:8px 12px;
  background:rgba(255,255,255,.12);color:#fff;font:inherit;font-size:var(--fs-footnote);cursor:pointer}
.pc-side.on{background:#fff;color:#000}
.pc-side:disabled{opacity:.4;cursor:default}
.pc-spacer{visibility:hidden}
.pc-shutter{width:72px;height:72px;border-radius:50%;border:4px solid #fff;background:#fff;box-shadow:inset 0 0 0 3px #000;
  cursor:pointer;transition:transform var(--fast) var(--ease)}
.pc-shutter:active{transform:scale(var(--press-scale-sm))}
.pc-shutter:disabled{opacity:.4;cursor:default}
.pc-opacity{display:flex;align-items:center;gap:10px;color:rgba(255,255,255,.8)}
.pc-opacity input{flex:1;accent-color:#fff}
.pc-picks{display:flex;gap:8px;overflow-x:auto;padding-bottom:2px;overscroll-behavior-x:contain}
.pc-picks::-webkit-scrollbar{display:none}
.pc-pick{flex:none;width:52px;height:68px;border-radius:10px;overflow:hidden;border:2px solid transparent;padding:0;background:#1c1c1e;cursor:pointer;color:#fff;font:inherit;font-size:var(--fs-caption)}
.pc-pick .thumb{width:100%;height:100%;object-fit:cover;border-radius:0;display:block}
.pc-pick.on{border-color:#fff}
@media (prefers-reduced-motion: reduce){.pp-flash{animation:none;outline:3px solid var(--acc)}.pp-tile,.pc-shutter{transition:none}}
.mviewer{
  position:absolute;inset:0;background:#000;color:#fff;display:flex;flex-direction:column;
  padding:var(--sat) 0 var(--sab);animation:pop-fade .2s var(--ease);
}
@keyframes pop-fade{from{opacity:0}to{opacity:1}}
.mviewer-bar{display:flex;align-items:center;justify-content:space-between;padding:6px 8px;flex:none}
.mviewer-acts{display:flex;gap:4px}
.mviewer .iconbtn{color:#fff;background:rgba(255,255,255,.12)}
.mviewer-count{font-size:.875rem;font-variant-numeric:tabular-nums;opacity:.85}
.mviewer-stage{flex:1;min-height:0;display:flex}
.exmedia.viewer{flex:1;min-width:0;margin:0;border-radius:0;background:#000;display:flex;align-items:center;justify-content:center}
.exmedia.viewer img,.exmedia.viewer video{width:100%;height:100%;max-height:100%;object-fit:contain;background:#000}
.exmedia.viewer .exmedia-x{height:100%;color:rgba(255,255,255,.5)}
.mviewer-nav{display:flex;justify-content:space-between;padding:8px 12px;flex:none}
[dir="rtl"] .mviewer-nav .icn{transform:scaleX(-1)}
.mviewer-ask{flex:none;padding:12px 16px;background:rgba(255,255,255,.08)}
.mviewer-ask-t{font-weight:600;margin-bottom:10px}
.mviewer-ask-b{display:flex;gap:8px;justify-content:flex-end}

.sethead{
  display:flex;align-items:center;gap:8px;padding:0 0 6px;
  font-size:var(--fs-caption);color:var(--label-2);font-weight:500;letter-spacing:0;
}
.sethead .n-sp{width:24px;flex:none}
.sethead .w-sp{flex:1.4;text-align:center}
.sethead .r-sp{flex:1;text-align:center}
/* Cardio's second heading switches Speed and Distance (#887): it reads as the heading it is,
   with a small swap glyph, and a hit area as tall as the row of headings. */
.sethead .hd-swap{all:unset;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:3px;
  min-height:24px;padding:0 4px;border-radius:6px;color:inherit;font:inherit;text-decoration:underline dotted;text-underline-offset:3px}
.sethead .hd-swap svg{font-size:.85em;opacity:.7}
.sethead .hd-swap:focus-visible{outline:2px solid var(--acc);outline-offset:1px}
.sethead .eff-sp{text-align:center}
.sethead .ck-sp{width:30px;flex:none}
.setrow{display:flex;align-items:center;gap:8px;padding:6px 0;position:relative}
.setrow+.setrow::before{
  content:'';position:absolute;inset-inline-start:32px;inset-inline-end:0;top:0;height:var(--hair);background:var(--sep);
}
.setph{margin:8px 0 2px;font-size:var(--fs-caption);font-weight:500;color:var(--label-2);display:flex;align-items:center;gap:10px}
.setph::after{content:'';flex:1;height:1px;background:var(--sep)}
.setsep{height:1px;background:var(--sep);margin:9px 0}
/* the per-side wrapper carries its own .n (the set number in front of the L/R rows) */
.setrow .n,.setrow-side>.n{
  width:24px;height:24px;border-radius:50%;background:var(--surface-2);color:var(--label-2);
  display:flex;align-items:center;justify-content:center;font-size:var(--fs-caption);font-weight:500;flex:none;
  position:relative;padding:0;border:0;font-family:inherit;cursor:pointer;
  transition:background var(--fast),color var(--fast);
}
.setrow .stp.w{flex:1.4;min-width:0}
.setrow .stp.r{flex:1;min-width:0}
/* The number outranks the buttons in every set row, not only the ones with an effort column
   that #235 covered: a 320 px phone left 0–6 px for the reps number and showed 102.5 as "102",
   and the cardio row's 10.5 km/h read "10" at 368 px (QA C2, C21, C24). The field reserves the
   widest value it shows at its font — "227.5" kg, "100" reps or "10.5" km/h (`--num`, incl.
   the field's 4 px padding and 2 px against font rounding) — and the two buttons give up width
   first, down to an 18 px floor, before anything is clipped. The cell itself is never narrower
   than number + two floors, so the row's flex hands a starving cell width from the others
   instead of clipping its buttons. */
.setrow .stp button{width:32px;height:44px}
/* Only the weight/reps buttons: `.effcell-stp` is a `.stp` too, and its value is a `<button>`,
   so a rule on `.setrow .stp button` would outrank `.effcell-stp .val` and stop the value from
   filling the cell (it bunched left with dead space next to it at desktop widths). */
.setrow .stp.w button,.setrow .stp.r button{flex:0 1 auto;min-width:var(--btn-floor)}
/* Settings → Text size (1.4.5): a set row's numbers grow with the text up to Large (×1.12) and no
   further, and their columns (`--num`) with them: at Larger and Largest the labels around them keep
   growing, but "227.5" and "10.5" still fit between the − and + of a 390 px row instead of
   clipping to "10.!". Smallest shrinks them as it shrinks everything. --text-k: lib/display-prefs.js. */
.setrow,.sethead{--num-k:min(var(--text-k, 1), 1.12)}
.setrow .stp .num{font-size:min(var(--fs-body), calc(17px * 1.12))}
.setrow .stp.w,.sethead .w-sp{--num:calc(48px * var(--num-k))}
.setrow .stp.r,.sethead .r-sp{--num:calc(39px * var(--num-k))}
.setrow .stp.w,.setrow .stp.r,.sethead .w-sp,.sethead .r-sp{--btn-floor:18px;min-width:calc(var(--num) + 2*var(--btn-floor))}
/* no buttons (Workout controls → steppers off): the number alone is the floor. The header
   carries the same `plain` so its columns freeze where the cells do. */
.setrow .stp.plain,.sethead.plain .w-sp,.sethead.plain .r-sp{--btn-floor:0px}
.setrow .stp.w .val,.setrow .stp.r .val{min-width:var(--num)}
/* A timed hold logs the seconds in the first column and the load in the second, so the two
   columns swap roles: the load carries "227.5" and needs the wider reserve and the bigger share,
   the seconds column "120". Without the swap the load input was 35 px for a 41.7 px "102.5" at
   368 and 412 px — "102.5 kg" read "102.!" — while the seconds column sat on 67 px for "120". */
.setrow.timed .stp.w,.sethead.timed .w-sp{flex:1;--num:calc(39px * var(--num-k))}
.setrow.timed .stp.r,.sethead.timed .r-sp{flex:1.4;--num:calc(48px * var(--num-k))}
/* The effort column is a single tap-to-pick button, not a stepper. It is a direct flex child
   of the row (like the .stp cells), carrying its own column width via flex. `align-self` and
   a fixed height stop the row from stretching it taller than the weight/reps cells; it is NOT
   inside `.stp`, so the stepper's 32px fixed button width (which wrapped "RIR") never applies. */
/* flex-basis:0 so the button's width comes from its flex share, not its text, and the column
   never jumps between an empty "RIR" and a logged "2". The unrated state uses `.is-empty`, not
   the generic `.empty` (which is a full-page empty-state with 44px padding — sharing that name
   inflated the cell to ~90px). */
.setrow .effcell,.sethead .eff-sp{flex:.8 1 0;min-width:0}
/* The whole effort column — empty cell, logged cell and header label alike, so the row does not
   jump when a rating is added and the label does not drift — never goes below what the logged
   stepper needs at its floor: 28 px value + two 16 px buttons + the 1.5 px borders. The row's
   flex hands the difference back to weight and reps, whose own buttons shrink for it. */
.setrow .effcell,.setrow .effcell-stp,.setrow.eff3 .effcell-stp,.sethead .eff-sp{min-width:64px}
.effcell{
  box-sizing:border-box;height:44px;border-radius:10px;
  background:var(--surface-2);border:1.5px solid transparent;
  color:var(--label);font-size:var(--fs-subhead);font-weight:600;letter-spacing:-.01em;
  font-variant-numeric:tabular-nums;white-space:nowrap;line-height:1;
  display:flex;align-items:center;justify-content:center;
  transition:background var(--fast),transform var(--fast),border-color var(--fast);
}
.effcell:active{transform:scale(var(--press-scale-sm))}
.effcell.is-empty{color:var(--label-2);font-weight:500;font-size:var(--fs-caption);letter-spacing:.02em}
/* a logged rating becomes a −/value/+ stepper, tinted by its effort band: the band colour
   fills the cell at low opacity (set inline via color-mix), borders it, and colours the value.
   the +/− buttons step 0.5 on the profile's scale; the value opens the picker. it carries the
   same column flex as the plain .effcell so the row does not jump when a rating is added. */
.setrow .effcell-stp,.setrow.eff3 .effcell-stp{
  height:44px;border-radius:10px;border:1.5px solid transparent;
  transition:background var(--fast),border-color var(--fast);
}
.effcell-stp button{color:inherit}
.effcell-stp>button[aria-label="Decrease"],
.effcell-stp>button[aria-label="Increase"]{width:26px;height:44px;font-size:var(--fs-subhead);opacity:.85;flex:0 1 auto;min-width:16px}
/* the value is the tap target for the picker, so it keeps a 28 px finger's width for "8.5" and
   the −/+ shrink first — on a 368 px phone it had collapsed to 4 px under its own digits, and a
   tap on the number stepped the rating instead of opening the picker (QA C22) */
.effcell-stp .val{
  flex:1;min-width:28px;display:flex;align-items:center;justify-content:center;
  font-size:var(--fs-subhead);font-weight:600;letter-spacing:-.01em;
  font-variant-numeric:tabular-nums;line-height:1;align-self:stretch;color:inherit;
}
.effcell-stp .val:active{background:var(--surface-3)}
/* the effort cell needs less room now (one short value, no +/- buttons), so weight/reps keep
   more of the row on narrow phones than they did when three steppers had to share it */
.setrow .effcell-stp,.setrow.eff3 .effcell-stp{flex:.8 1 0}
.setrow.eff3 .effcell-stp{flex:.7 1 0}
.setrow.eff3,.sethead.eff3{gap:6px}
.setrow.eff3 .stp.w,.sethead.eff3 .w-sp{flex:1.4}
.setrow.eff3 .stp.r,.sethead.eff3 .r-sp{flex:1.1}
.setrow.eff3 .effcell,.sethead.eff3 .eff-sp{flex:.7 1 0}
.setrow.eff3 .stp.w button,.setrow.eff3 .stp.r button{width:26px}
.setrow.eff3 .stp .num{font-size:min(.875rem, calc(14px * 1.12))}
/* the same reserved widths as a plain row's, at the smaller font */
.setrow.eff3 .stp.w,.sethead.eff3 .w-sp{--num:calc(41px * var(--num-k))}
.setrow.eff3 .stp.r,.sethead.eff3 .r-sp{--num:calc(30px * var(--num-k))}
/* A cardio row with the incline is eff3 too, and its middle column is the speed or distance:
   "10.5" needs more than a reps count, at 360 px it read "10.!" (full QA 146). The incline beside
   it gives the width back. */
.setrow.eff3 .stp.r.dec,.sethead.eff3 .r-sp.dec{--num:calc(36px * var(--num-k))}
.setrow.eff3 .effcell-stp>button[aria-label="Decrease"],
.setrow.eff3 .effcell-stp>button[aria-label="Increase"]{width:22px}
.setrow.eff3 .effcell-stp .val{font-size:.875rem}
/* effort quick picker sheet: colour-coded preset buttons, hardest (purple) first */
/* effort picker: the ⋯-menu list with the value in the icon square, tinted per band; the
   exact-value row carries the same stepper as the logged cell in the set row. */
.effpick.menu-list .menu-item .effpick-n{
  background:var(--bc);color:#fff;font-size:var(--fs-footnote);font-weight:700;letter-spacing:-.02em;
  font-variant-numeric:tabular-nums;
}
.effpick .menu-item.on{background:var(--surface);background:color-mix(in srgb,var(--bc) 14%,var(--surface))}
.effpick .menu-on.is-on{color:var(--bc)}
.effpick .effpick-free{padding-inline-end:8px}
.effpick .effpick-free .stp{flex:none;width:148px}
.effpick .effpick-free .stp .num{font-size:var(--fs-body);font-weight:600}
.effpick .effpick-free .stp .num::placeholder{color:var(--label-3);font-weight:500}
/* A ticked set fades back. Its parts fade, not the row: the number keeps full opacity and is drawn
   in the faded colours instead, so the set-vs-last arrow and the failure mark on it stay readable
   (at .45 the light theme's arrow was 2:1). The look is the same as the old row opacity. */
.setrow.done>*:not(.n){opacity:.6}
/* .45 left the text at 1.8 to 3.1:1. At .6 the --label text holds 5.7:1 (light) and the units and
   empty cells, which are --label-2 and would fade to ~2.5:1, take --label so they land the same. */
.setrow.done .stp .val i,.setrow.done .effcell.is-empty{color:var(--label)}
.setrow.done .n{background:var(--acc);color:var(--on-acc)}

/* Swipe on sets (v1.3.11, components/SwipeRow.jsx). The row slides over two panes: Copy at the
   start of the line, Delete at its end, each as wide as the swipe has gone and zero wide at rest.
   pan-y leaves vertical scroll to the browser and hands sideways moves to the row. */
.swrow{position:relative;overflow:hidden;border-radius:10px;touch-action:pan-y;-webkit-touch-callout:none}
.swrow.dragging{-webkit-user-select:none;user-select:none}
/* Plan's lists (v1.3.11): the row is a whole .item card, so the swipe clips to the card's corners */
.swrow.swrow-item{border-radius:var(--r-card)}
.swfront{position:relative;z-index:1;background:var(--surface)}
/* Its own layer only while it moves: on every row it was a layer per set (#431). */
.swrow.dragging .swfront,.swrow.go-del .swfront,.swrow.go-cp .swfront{will-change:transform}
.swpane{position:absolute;top:0;bottom:0;width:0;overflow:hidden;z-index:0}
.swpane.del{inset-inline-end:0;background:linear-gradient(rgba(255,69,58,0.22),rgba(255,69,58,0.22)),var(--surface);background:color-mix(in srgb,var(--red) 22%,var(--surface))}
.swpane.cp{inset-inline-start:0;background:var(--acc-soft)}
.swpane button{position:absolute;top:0;bottom:0;width:76px;padding:0;color:#fff;transition:width .16s var(--ease)}
.swpane.del button{inset-inline-end:0;background:var(--red)}
.swpane.cp button{inset-inline-start:0;background:var(--acc);color:var(--on-acc)}
.swpane.armed button{width:100%}
.swpane .lab{position:absolute;top:0;bottom:0;width:76px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;font-size:var(--fs-caption)}
.swpane.del .lab{inset-inline-start:0}
.swpane.cp .lab{inset-inline-end:0}
.swpane .lab .icn{font-size:1.3125rem;transform:scale(.8);transition:transform .16s var(--ease)}
.swpane .lab b{font-weight:500}
.swpane.armed .lab .icn{transform:scale(1)}
.swpane.armed .lab b{font-weight:800}
/* The last set cannot go: the delete side shows grey and never fills. */
.swpane.del.dis{background:var(--surface-2)}
.swpane.del.dis button{background:var(--surface-3);color:var(--label-3)}
.swpane.del.dis.armed button{width:76px}
.swrow.flash .swfront{animation:swflash .4s ease}
@keyframes swflash{0%,35%{background:linear-gradient(var(--acc-line),var(--acc-line)),var(--surface);background:color-mix(in srgb,var(--acc) 28%,var(--surface))}100%{background:var(--surface)}}
.swrow.flash-red .swfront{animation:swflashr .5s ease}
@keyframes swflashr{0%,35%{background:linear-gradient(rgba(255,69,58,0.22),rgba(255,69,58,0.22)),var(--surface);background:color-mix(in srgb,var(--red) 22%,var(--surface))}100%{background:var(--surface)}}
/* The first-use hint under the row it nudged. */
.swhint{display:flex;justify-content:center;padding:4px 0 6px}
.swhint button{display:inline-flex;align-items:center;gap:8px;background:var(--acc-soft);color:var(--acc-ink);border-radius:99px;padding:7px 12px;font-size:var(--fs-footnote);font-weight:600;animation:swhintin .3s var(--ease);text-align:start}
.swhint .icn{font-size:var(--fs-subhead);flex:none}
.swhint .icn:last-child{opacity:.7}
@keyframes swhintin{from{opacity:0;transform:translateY(-4px)}}
.vh{position:absolute!important;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0}

/* one-sided (unilateral) sets (issue #60): the set number sits beside a two-row L/R stack, each
   side its own weight/reps/effort + done tick. The two inner rows reuse .setrow so their columns
   line up with the header exactly like a straight set — only the leading .n circle is replaced by
   a small L/R badge of the same width. */
.setrow-side{display:flex;align-items:center;gap:8px;padding:4px 0;position:relative}
.setrow-side+.setrow-side::before{content:'';position:absolute;inset-inline-start:32px;inset-inline-end:0;top:0;height:var(--hair);background:var(--sep)}
.setrow-side>.n{align-self:center}
.setrow-side .side-rows{flex:1;min-width:0;display:flex;flex-direction:column}
/* inner side rows: no leading number circle (the badge takes its place), no top hairline between
   the two sides of the same set — they read as one unit. */
.setrow-side .setrow.side{padding:4px 0}
.setrow-side .setrow.side+.setrow.side::before{display:none}
.sidetag{
  width:24px;height:24px;border-radius:8px;background:var(--surface-2);color:var(--label-3);
  display:flex;align-items:center;justify-content:center;font-size:var(--fs-caption2);font-weight:600;flex:none;
}
/* A one-sided row with an effort column is the tightest line in the app: set number, L/R badge,
   two steppers, effort, tick. On a narrow phone the reps stepper's two buttons took all of its
   width and the number between them was gone (issue #235, 368 px). The number outranks the
   buttons here: slimmer buttons, tighter gaps, and reps gets the same share as the weight. */
.setrow-side .setrow.side.eff3{gap:4px}
.setrow-side .setrow.side.eff3 .stp.r{flex:1.4}
.setrow-side .setrow.side.eff3 .effcell,.setrow-side .setrow.side.eff3 .effcell-stp{flex:.6 1 0}
.setrow-side .setrow.side.eff3 .stp.w button,.setrow-side .setrow.side.eff3 .stp.r button{width:20px}
/* The header is laid out like a straight row, but in front of an L/R row's weight cell sit the
   set number, its gap AND the side badge, so over per-side rows the labels stood 17–23 px left
   of their cells (QA C5). `.per-side` (set by Workout.jsx) widens the number slot by the badge
   and takes the badge's gap as its own, so header and rows share one column track; with an
   effort column it also mirrors the side rows' own shares (reps 1.4, effort .6). */
.sethead.per-side .n-sp{width:56px}
.sethead.per-side.eff3{gap:4px}
.sethead.per-side.eff3 .r-sp{flex:1.4}
.sethead.per-side.eff3 .eff-sp{flex:.6 1 0}
@media (max-width:400px){
  /* the same squeeze on a plain row, where the list view's own inset costs the last pixels */
  .setrow.eff3 .stp.w button,.setrow.eff3 .stp.r button{width:21px}
  .setrow.eff3 .stp.r,.sethead.eff3 .r-sp{flex:1.25}
  .setrow-side{gap:5px}
  /* and on every L/R row, with or without an effort column — the default profile (no effort,
     buttons on) lost the per-side reps number the same way at 320 and 368 px (QA C2, C3) */
  .setrow-side .setrow.side{gap:4px}
  .setrow-side .setrow.side .sidetag{width:20px}
  /* its number grows with the text only up to Large, like every set row's (--num-k above): at
     Largest a rem-sized "12.5" outgrew its fixed 41 px and read "12.!" (QA 1.4.5, 360 px) */
  .setrow-side .setrow.side .stp .num{font-size:min(.875rem, calc(14px * var(--num-k)))}
  .setrow-side .setrow.side .stp.w,.sethead.per-side .w-sp{--num:calc(41px * var(--num-k))}
  .setrow-side .setrow.side .stp.r,.sethead.per-side .r-sp{--num:calc(30px * var(--num-k))}
  .setrow-side .side-rows .setrow.side .stp.w button,.setrow-side .side-rows .setrow.side .stp.r button{width:18px}
  /* number 24 + gap 5 + badge 20; the row's 4 px gap is the header's too */
  .sethead.per-side{gap:4px}
  .sethead.per-side .n-sp{width:49px}
}
/* The effort column steps down twice on the way to a narrow screen, not once. Its −/+ are gone
   below 360 px (see the 359 px query), and from 366 px an L/R row carries them at full size in a
   sets card two insets deep — in a list unit, or in a superset card. In between it could do
   neither: the 64 px the pill needs for a 28 px value and two 16 px button floors left the row
   6, 5, 4, 3, 2 and 1 px wider than its card's content box at 360–365 px, so its done tick sat
   in the card's side padding. The −/+ give way there too, to a 12 px floor — they are what the
   cell sheds first, a pixel further down they go altogether — and the row keeps everything that
   carries meaning: the rating stays a 28 px tap target, the weight and reps columns keep their
   numbers, their buttons and their floors, and the header keeps its single line ("WEIGHT (KG)"
   has 1.5 px to spare in a 77 px column and would wrap if the weight column paid instead).
   An L/R row in a superset in the list view has no −/+ to shrink below 430 px; the rule for it
   below is more specific and keeps the cell at 34 px. */
@media (min-width:360px) and (max-width:365px){
  .setrow.side .effcell,.setrow.side .effcell-stp,.sethead.per-side .eff-sp{min-width:56px}
  .setrow.side .effcell-stp>button[aria-label="Decrease"],
  .setrow.side .effcell-stp>button[aria-label="Increase"]{min-width:12px}
}
/* An L/R row with an effort column inside a superset in the list view sits behind three insets
   (unit, superset card, sets card). It used to drop the RIR −/+ here and hand the width to an
   oversized weight cell — but the rating is the field you reach for most on a unilateral set, so
   it keeps the same −/+ stepper a normal row has, just shrunk, and the weight cell pays for it
   instead. The effort cell reserves its 28 px value plus two 12 px button floors (≈54 px); the
   weight column gives up the matching width (a per-side weight is one limb's load, so its 48 px
   reserve was generous), so the row's total is unchanged and everything still fits at 412 px. */
@media (max-width:429px){
  .wl-unit .ss-card .setrow.side .effcell-stp>button[aria-label="Decrease"],
  .wl-unit .ss-card .setrow.side .effcell-stp>button[aria-label="Increase"]{min-width:12px}
  .wl-unit .ss-card .setrow.side .effcell,.wl-unit .ss-card .setrow.side .effcell-stp,.wl-unit .ss-card .sethead.per-side .eff-sp{min-width:54px}
  /* reclaim the +/-'s room from the weight column: a slimmer number reserve and tighter button
     floors, the same shape the 320 px step-down below already gives weight on these rows */
  .wl-unit .ss-card .setrow.side.eff3 .stp.w:not(.plain),.wl-unit .ss-card .sethead.per-side.eff3:not(.plain) .w-sp{--btn-floor:12px}
  .wl-unit .ss-card .setrow.side.eff3 .stp.w,.wl-unit .ss-card .sethead.per-side.eff3 .w-sp{--num:33px}
  .wl-unit .ss-card .setrow.side.eff3 .stp.w button{width:18px}
}
/* Below 360 px a row with an effort column cannot hold three numbers and six buttons: with the
   set number, tick and gaps gone a card leaves ~178 px, and 102.5 / 12 / 8.5 at their floors need
   ~197. The effort −/+ give way there on every row — the value stays (26 px for "8.5" plus the
   border), still opens the picker on tap, and the picker's exact row steps in halves as before;
   weight and reps keep their buttons. */
@media (max-width:359px){
  .setrow .effcell-stp>button[aria-label="Decrease"],.setrow .effcell-stp>button[aria-label="Increase"]{display:none}
  .setrow .effcell,.setrow .effcell-stp,.setrow.eff3 .effcell-stp,.sethead .eff-sp,
  .wl-unit .ss-card .setrow.side .effcell,.wl-unit .ss-card .setrow.side .effcell-stp,.wl-unit .ss-card .sethead.per-side .eff-sp{min-width:29px}
  .setrow .effcell-stp .val{min-width:26px}
  /* an L/R row with an effort column is still over by 14 px in a card at 320 px (badge 20, 77 + 66 +
     29 for the three cells, tick 30, four gaps): one notch further there — 16 px button floors
     and a 13 px number — and it fits with two pixels to spare. Not with the buttons off (`plain`),
     where the number alone is the floor. */
  .setrow-side .setrow.side.eff3 .stp.w:not(.plain),.setrow-side .setrow.side.eff3 .stp.r:not(.plain),.sethead.per-side.eff3:not(.plain) .w-sp,.sethead.per-side.eff3:not(.plain) .r-sp{--btn-floor:16px}
  /* 13 px at most: the row has no room to grow with the text here (QA 1.4.5, Largest read "12.!") */
  .setrow-side .setrow.side.eff3 .stp .num{font-size:min(var(--fs-footnote), 13px)}
  .setrow-side .setrow.side.eff3 .stp.w,.sethead.per-side.eff3 .w-sp{--num:38px}
  .setrow-side .setrow.side.eff3 .stp.r,.sethead.per-side.eff3 .r-sp{--num:28px}
  /* A weighted timed hold has one control more than a straight row (the play button before the
     tick) and was 15 px over at 320 px with the full-size floors: seconds ("120") and the load
     ("102.5") at the 14 px size and 16 px button floors, as an effort row does. */
  .setrow.timed .stp .num{font-size:.875rem}
  .setrow.timed .stp.w,.sethead.timed .w-sp{--num:30px}
  .setrow.timed .stp.r,.sethead.timed .r-sp{--num:41px}
  .setrow.timed .stp.w:not(.plain),.setrow.timed .stp.r:not(.plain),.sethead.timed:not(.plain) .w-sp,.sethead.timed:not(.plain) .r-sp{--btn-floor:16px}
}
/* a side row is a .setrow, so its children already fade; fading the row too stacked to .36 */
.setrow.side.done .sidetag{background:var(--acc);color:var(--on-acc)}

/* drop-set drops / rest-pause bursts riding on a work row, editable like the row itself
   (issue: drop-sets & rest-pause) */
/* Cardio's effort chip (Q5): a quiet pill under the row until rated, then the value in its effort
   colour. 28px tall to sit light under the row; the ::before lends it a 40px tap area. */
.cardio-eff-line{display:flex;padding-inline:32px 0;margin:-3px 0 5px}
.cardio-eff{position:relative;display:inline-flex;align-items:center;gap:5px;height:28px;padding:0 11px 0 9px;border-radius:99px;
  border:1px dashed var(--label-3);background:transparent;color:var(--label-2);font:inherit;font-size:var(--fs-caption);font-weight:500;
  font-variant-numeric:tabular-nums;white-space:nowrap;cursor:pointer;transition:transform 160ms var(--ease),background-color 160ms ease}
.cardio-eff::before{content:'';position:absolute;inset:-6px -2px}
.cardio-eff .icn{font-size:var(--fs-footnote)}
.cardio-eff.on{border-style:solid;border-color:var(--eff);color:var(--eff);background:var(--surface-2);background:color-mix(in srgb,var(--eff) 16%,var(--surface-2));font-weight:600}
.cardio-eff:active:not(:disabled){transform:scale(var(--press-scale))}
.cardio-eff:disabled{opacity:.45;cursor:default}
.cardio-eff:focus-visible{outline:2px solid var(--acc);outline-offset:2px}
.focus-cardio-eff{display:flex;justify-content:center;margin-top:10px}
.focus-cardio-eff .cardio-eff{height:34px;padding:0 14px 0 12px;font-size:var(--fs-subhead)}
@media (prefers-reduced-motion:reduce){.cardio-eff{transition:none}}
.subrow{display:flex;align-items:center;gap:6px;padding-block:3px;padding-inline:32px 0}
/* A done set's drops and bursts are done with it (Discord, dark._.ninja): greyed like the row. */
.subrow.done>*{opacity:.6}
/* Under an L/R row the set number already sits outside the .side-rows box, so the indent that
   tucks a straight row's drops under its number would be paid twice — at 320 px both number
   fields of a per-side drop collapsed to 0 px (QA C3). The label starts under the badge instead. */
.setrow-side .side-rows .subrow{padding-inline-start:0}
.subrow .subn{font-size:var(--fs-caption2);color:var(--label-3);flex:none;width:46px}
/* the number outranks the buttons here as in the row above: room for "227.5" (a drop's weight)
   or "100" (the second mini is always reps) at 13 px, and the buttons shrink to 16 px first */
.subrow .stp.mini{flex:1;--num:38px;min-width:calc(var(--num) + 32px)}
.subrow .stp.mini+.stp.mini{--num:28px}
.subrow .stp.mini button{width:26px;height:30px;flex:0 1 auto;min-width:16px}
.subrow .stp.mini .val{min-width:var(--num)}
.subrow .stp.mini .num{font-size:var(--fs-footnote);min-height:30px}
.subrow .iconbtn{width:26px;height:26px;font-size:var(--fs-caption2);flex:none}
/* A cardio row with the incline is three steppers too, and at 320 px it pushed the tick past the
   card's edge. Below 360 px the incline gives up its −/+ like the effort column does: the number
   stays and takes a typed grade. */
@media (max-width:359px){
  .setrow .stp.inc:not(.plain)>button{display:none}
  .setrow .stp.inc,.sethead .inc-sp{--btn-floor:0px}
}
/* label 46, two minis at their floors 70 + 60, the ✕ and three gaps: 252 px with the indent — the
   whole row at 320 px. The label starts under the number circle's inner edge there instead. */
@media (max-width:359px){
  .subrow,.plateline{padding-inline-start:24px}
}
/* Plate line under a set row (Workout.jsx loadLine): the stack for this row's weight, what is
   missing from the inventory, and what to strip/add from the row above. */
.plateline{display:flex;align-items:center;gap:6px;padding-block:0 5px;padding-inline:32px 0;font-size:var(--fs-caption);color:var(--label-2);line-height:1.3}
.plateline .icn{font-size:var(--fs-caption);flex:none;opacity:.8}
.plateline .short{color:var(--orange)}
.plateline .moves{margin-inline-start:auto;color:var(--label-3);font-variant-numeric:tabular-nums;white-space:nowrap}
/* The number is the set's menu (drop / burst / remove); a 24px circle needs a finger-sized hit area. */
.setrow .n::before{content:'';position:absolute;inset:-10px}
/* A set taken to failure: a small "F" on the number's corner, in the colour the effort scale
   gives "nothing left" (effort.js EFFORT_BANDS). */
.setrow .n .failmark,.setrow-side>.n .failmark{position:absolute;top:-5px;inset-inline-end:-6px;min-width:13px;height:13px;padding:0 2px;border-radius:7px;background:var(--purple);color:#fff;font-size:.5625rem;font-weight:700;line-height:13px;text-align:center;pointer-events:none}
/* Set vs last time (#907): a small arrow on the set's number, the bottom corner (the failure "F"
   has the top one). A raised chip with a hairline (P11), so it reads over a ticked number's
   green; the glyph in the status inks, never the bare system colours (1.4.5 features pass). */
.setrow .n .settrend,.setrow-side>.n .settrend{position:absolute;bottom:-6px;inset-inline-end:-7px;min-width:15px;height:15px;padding:0 2px;border-radius:8px;
  background:var(--surface-raised);box-shadow:0 0 0 1px var(--raised-line);font-size:var(--fs-caption2);font-weight:700;line-height:15px;text-align:center;pointer-events:none}
.settrend.inline{display:inline-block;margin-inline-start:3px;font-weight:700;font-size:.95em}
.settrend.up{color:var(--green-ink)}
.settrend.same{color:var(--label-2)}
.settrend.down{color:var(--orange-ink)}
/* A note on one set: a quiet row under the set, on the plate line's indent, that opens the note.
   32px tall with a hit area reaching into the gaps around it (44px); a row, so a press fills
   (P13). In History, a mark after the set and the note under the exercise. */
.setnote-line{position:relative;display:flex;align-items:center;gap:6px;width:100%;min-height:32px;margin:0 0 2px;padding-block:4px;padding-inline:32px 4px;border:0;border-radius:var(--r-sm);
  background:none;color:var(--label-2);font:inherit;font-size:var(--fs-caption);line-height:1.3;text-align:start;cursor:pointer;min-width:0;transition:background var(--fast)}
.setnote-line::before{content:'';position:absolute;inset:-6px 0}
.setnote-line:active{background:var(--press-fill)}
.setnote-line .icn{flex:none;font-size:var(--fs-caption);color:var(--gold-ink)}
.setnote-line span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;min-width:0}
@media (max-width:359px){.setnote-line{padding-inline-start:24px}}
.setnote-mark{display:inline-block;margin-inline-start:3px;font-size:var(--fs-caption2);color:var(--gold-ink);vertical-align:-1px}
/* Records on the set (lib/set-records.js, components/SetRecord.jsx). The trophy line arrives once,
   the moment the set is ticked: a short rise from just under full size, then it sits still. Rare
   enough to earn a little motion; reduced motion keeps only the fade. The hint before a set is
   quieter still, the same size and colour as the plan line. */
.setrec{display:flex;align-items:center;gap:6px;min-height:24px;margin:0 0 2px;padding-inline:32px 4px;
  font-size:var(--fs-caption);line-height:1.3;color:var(--label-2);animation:setrec-in var(--med) var(--ease) both}
.setrec .icn{flex:none;font-size:var(--fs-footnote);color:var(--gold-ink);animation:setrec-pop 360ms var(--ease) both}
.setrec b{color:var(--gold-ink);font-weight:600}
.setrec span{min-width:0}
.setrec-hint{display:flex;align-items:center;gap:6px;min-height:22px;margin:0 0 2px;padding-inline:32px 4px;font-size:var(--fs-caption);line-height:1.3;color:var(--label-2)}
.setrec-hint .icn{flex:none;font-size:var(--fs-caption);opacity:.8}
.setrec-mark{display:inline-block;margin-inline-start:3px;font-size:var(--fs-caption);color:var(--gold-ink);vertical-align:-1px}
@keyframes setrec-in{from{opacity:0;transform:translateY(-3px)}to{opacity:1;transform:none}}
@keyframes setrec-pop{0%{transform:scale(.8);opacity:0}60%{transform:scale(1.12);opacity:1}100%{transform:scale(1)}}
@media (max-width:359px){.setrec,.setrec-hint{padding-inline-start:24px}}
@media (prefers-reduced-motion:reduce){.setrec,.setrec .icn{animation:fade-only var(--fast) ease both}}
@keyframes fade-only{from{opacity:0}to{opacity:1}}
.setnote-hist{margin-top:3px;display:flex;gap:4px;align-items:baseline}
.setnote-hist .icn{flex:none;font-size:var(--fs-caption2);color:var(--gold-ink);transform:translateY(1px)}
/* No +/- buttons: the number field takes the whole cell and is the tap target. */
.stp.plain{grid-template-columns:1fr}
.stp.plain .val{width:100%}
.stp.plain .num{width:100%;text-align:center}
/* --- menu sheet (the workout's "more" menus) --- */
.menu-list .menu-item{min-height:52px;padding:8px 12px}
.menu-list .menu-item .lrow-i{width:32px;height:32px;font-size:var(--fs-callout);background:var(--surface-2);color:var(--label)}
.menu-list .menu-item.danger .tt,.menu-list .menu-item.danger .lrow-i{color:var(--red)}
.menu-list .menu-item.disabled{opacity:.4;pointer-events:none}
.menu-on{color:transparent;font-size:var(--fs-callout);flex:none}
.menu-on.is-on{color:var(--acc-ink)}
/* A grouped menu (menuSheet's `sections`): groups sit apart, each with a small header, so a long
   list reads as four short ones. */
.menu-group.grouped+.menu-group.grouped{margin-top:14px}
.menu-group.grouped .menu-list{gap:0;background:var(--surface);border-radius:var(--r-card);overflow:hidden}
.menu-group.grouped .menu-item{border-radius:0;position:relative}
.menu-group.grouped .menu-item+.menu-item::before{
  content:'';position:absolute;top:0;inset-inline-start:56px;inset-inline-end:0;height:var(--hair);background:var(--sep-op);
}
.menu-sec{font-size:var(--fs-footnote);font-weight:600;color:var(--label-2);padding:0 6px 6px;letter-spacing:.005em}
.menu-list .menu-item.accent .lrow-i{background:var(--acc);color:var(--on-acc)}
.menu-chev{color:var(--label-3);font-size:.875rem;flex:none}
[dir="rtl"] .menu-chev{transform:scaleX(-1)}
/* The "More" fold: its sub lists what is inside on one line, cut with an ellipsis. */
.menu-list .menu-more .grow{min-width:0}
.menu-list .menu-more .ss{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
[dir="rtl"] .menu-more .menu-chev{transform:none}
.setextra{display:flex;flex-wrap:wrap;gap:6px;margin:2px 0 8px 32px}
.setextra .chip.add{display:inline-flex;align-items:center;gap:4px;color:var(--acc-ink)}
.setextra .chip.add svg{width:13px;height:13px}
.setextra .chip.add:disabled{opacity:.35}
/* why the next target is what it is (issue #17) */
.progline{
  width:100%;display:flex;align-items:flex-start;gap:7px;margin:6px 0 2px;padding:0;
  text-align: start;font-size:var(--fs-footnote);line-height:1.38;color:var(--acc-ink);
}
.progline.warn{color:var(--gold-ink)}
.progline svg{flex:none;margin-top:2px}
/* Programmes (#159, views/Programmes.jsx): the running one on Home, in Plan and on its own screen.
   Every row keeps to one line on a 320px phone: the name gives way, the chip never does. */
.prog-chip{max-width:100%;margin:0 0 8px;color:var(--acc-ink)}
.prog-chip span{overflow:hidden;text-overflow:ellipsis}
.prog-strip{width:100%;display:flex;align-items:center;gap:8px;margin:0 0 12px;padding:10px 12px;
  border-radius:12px;background:var(--surface);color:var(--label);text-align:start;font-size:var(--fs-subhead)}
.prog-strip .grow{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.prog-strip .tag{flex:none}
.prog-strip svg{flex:none;color:var(--acc-ink)}
.prog-run{margin-bottom:16px}
.prog-run .prog-name{font-weight:500;font-size:var(--fs-body);line-height:1.25;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.prog-run .tag{flex:none;white-space:nowrap}
.prog-bar{height:4px;border-radius:2px;background:var(--surface-3);margin-top:10px;overflow:hidden}
.prog-bar span{display:block;height:100%;background:var(--acc);border-radius:2px}
.prog-actions{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}
.prog-actions.col{flex-direction:column;margin-top:16px}
.prog-lift .lrow-t{font-size:var(--fs-subhead)}
.prog-pct{flex:none;display:flex;align-items:baseline;gap:3px;background:var(--surface-2);border-radius:10px;padding:0 10px}
.prog-pct .num{width:4ch;min-height:40px;text-align:end;background:none;border:none;outline:none;font-size:var(--fs-body);font-weight:500}
.prog-pct i{font-style:normal;font-size:var(--fs-footnote);color:var(--label-2)}
.lrow.prog-now .lrow-t{color:var(--acc-ink);font-weight:600}
.prog-weeks .stp{flex:none;width:136px}
/* "Last time" / "Best set" under the plan line (#173): a button that switches between the two,
   looking like the plain line it replaced, with a small icon to say it can be tapped. */
.refline{width:100%;display:flex;align-items:flex-start;gap:6px;margin-bottom:4px;padding:0;text-align:start}
/* The plan and the last time are what you read between sets, so they sit in the secondary grey, not
   the tertiary one (2.5:1, which the gym's light washed out). .dim stays on them for the markup. */
.planline.dim,.refline.dim{color:var(--label-2)}
.refline svg{flex:none;margin-top:2px;font-size:var(--fs-caption)}
/* an exercise kept out of progression for this session, with its undo */
.noprog{display:flex;align-items:center;gap:7px;margin:0 0 6px;font-size:var(--fs-footnote);line-height:1.38;color:var(--orange)}
.noprog svg{flex:none}
.noprog .chip{margin-inline-start:auto;padding:3px 11px;font-size:var(--fs-footnote);color:var(--orange);background:rgba(255,159,10,0.14);background:color-mix(in srgb,var(--orange) 14%,transparent)}

/* start a timed set (issue #16) — sits where you'd otherwise reach for the checkbox */
.setrow .setgo{
  width:30px;height:30px;border-radius:50%;flex:none;
  display:flex;align-items:center;justify-content:center;
  background:var(--surface-2);color:var(--acc-ink);font-size:.875rem;
  transition:background var(--fast),opacity var(--fast);
}
.setrow .setgo{position:relative}
.setrow .setgo::before{content:'';position:absolute;inset:-7px -3px}   /* 30px look, 44px tall; narrower sideways so it stays off the stepper and the tick */
.setrow .setgo:disabled{opacity:.3;cursor:default}
.setrow .setgo:not(:disabled):active{background:var(--surface-3)}
/* exercise-config sheet: three steppers side by side on narrow phones */
.cfgrow{gap:8px}
.cfgrow>div{flex:1;min-width:0}
.cfgrow .stp button{width:min(30px, calc(30px / var(--text-k, 1)))}
/* Settings → Text size at Larger and Largest: three steppers abreast left the number 31px at
   360, "108" read "10" (Tools → Load for reps at an RPE, full QA 146). Like the set row, the
   number stops growing past Large and the buttons give back what the bigger text took. */
.cfgrow .stp .num{font-size:min(var(--fs-body), calc(17px * 1.12))}
.cfgrow .stp-l{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
/* The double-progression row holds four (Step / Reps from / Reps up to / Deload 1RM). Each stepper
   already spends 64px on its two buttons, so four abreast left the input 1px at 320 and 13px at
   368 — "1.25" showed as "1.2", "90" as "9(". Below 480px the row wraps into two pairs instead;
   from there up four abreast still leaves the input 40px or more. The basis is half the row minus
   half the gap, so each line takes exactly two. */
@media (max-width:479px){
  .cfgrow.cfgrow-4{flex-wrap:wrap}
  .cfgrow.cfgrow-4>div{flex-basis:calc(50% - 4px)}
}
/* Three abreast at 320 (Sets / Reps / Weight) left the weight 25px: "72.5" read "72." (night QA
   146). Narrower buttons below 360px give it back 16px; they stay 44px tall, the tap target. */
@media (max-width:359px){.cfgrow:not(.cfgrow-4) .stp button{width:min(22px, calc(30px / var(--text-k, 1)))}}

/* --- rest timer --- */
/* One row: the clock (a button, tap to set the time left), then the controls; the progress is a
   thin line along the top edge, so it takes no width from them. On the workout screen, which has
   no tab bar (body.no-tabbar, App.jsx), the bar is docked to the bottom edge; anywhere else it
   sits just above the tab bar. */
#timer{
  position:fixed;inset-inline-start:12px;inset-inline-end:12px;bottom:calc(88px + var(--sab));z-index:60;
  /* nearly opaque: the set rows underneath were reading through the old 82% and made the
     clock hard to pick out mid-set. The blur stays, so it still sits above the page. */
  background:var(--surface-raised);background:color-mix(in srgb,var(--surface-raised) 97%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px);
  border-radius:var(--r-lg);padding:12px 12px 10px;overflow:hidden;
  display:flex;align-items:center;gap:10px;
  box-shadow:inset 0 0 0 var(--hair) var(--raised-line),0 12px 34px -8px rgba(0,0,0,.55);
  animation:slideup var(--med) var(--ease);
}
@keyframes slideup{from{transform:translateY(16px);opacity:0}to{transform:none;opacity:1}}
#timer .bar{position:absolute;top:0;inset-inline-start:0;inset-inline-end:0;height:3px;background:var(--surface-3)}
#timer .bar i{display:block;height:100%;background:var(--acc);transform-origin:left center;transition:transform 1s linear;will-change:transform}
[dir="rtl"] #timer .bar i{transform-origin:right center}
/* The clock is what the bar is for, so it never gives up width: the buttons do (Skip is the one that
   gives: in a long language on a narrow phone it becomes an icon, RestTimer.jsx useSkipFits). The label under the
   clock fills the clock's width but does not widen it. */
#timer .tclock{flex:none;min-width:0;display:flex;flex-direction:column;align-items:flex-start;text-align:start;padding:2px 0}
#timer .t{font-size:1.75rem;font-weight:600;line-height:1.1;letter-spacing:-.026em;font-variant-numeric:tabular-nums;white-space:nowrap}
/* The rest clock is as wide as the wider of its two faces, the time and Ready: the face not
   showing sits in a hidden zero-height line (data-alt), so turning Ready does not move the
   buttons beside it. */
#timer.rest .t{display:flex;flex-direction:column}
#timer.rest .t::after{content:attr(data-alt);height:0;overflow:hidden;visibility:hidden}
#timer .lbl{
  font-size:var(--fs-caption);color:var(--label-2);width:0;min-width:100%;margin-top:1px;
  display:inline-flex;align-items:center;gap:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
#timer .lbl .icn{font-size:.625rem;flex:none;opacity:.8}
#timer .acts{display:flex;align-items:center;justify-content:flex-end;gap:6px;flex:1 1 auto;min-width:0}
#timer .acts .btn{padding-top:11px;padding-bottom:11px}   /* sweaty hands, mid-set */
#timer .acts .adj{padding-inline:9px;gap:2px}
#timer .acts .btn.plain{background:var(--surface-2);color:var(--label)}
#timer .acts .btn.plain:active{background:var(--surface-3)}
#timer .acts .btn{flex:none}
#timer .acts .skip{min-width:min(70px,100%);flex:0 1 auto}
#timer .acts .skip > span{display:grid;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
/* Skip and Dismiss stacked in one cell, the one not in use hidden, so the button keeps one width
   between counting and Ready; so does the pause slot, kept invisible once the rest is over. */
#timer .acts .skip > span > span{grid-area:1/1;min-width:0;overflow:hidden;text-overflow:ellipsis}
#timer .acts .skip .off,#timer .acts .pause-slot{visibility:hidden}
/* Hidden copies of both labels, at their natural width, that RestTimer measures to decide
   whether Skip shows its label or only its icon (skip-forward, or × once Ready). */
#timer .acts .skip{position:relative}
#timer .acts .skip > .skip-probe{position:absolute;inset-inline-start:0;top:0;visibility:hidden;pointer-events:none;display:block;overflow:visible;width:max-content}
#timer .acts .skip > .skip-probe > span{display:block;width:max-content;white-space:nowrap}
#timer .acts .skip.icon-only{min-width:0}
/* A paused rest reads as held: the clock and the bar step back until it runs again. */
#timer.rest.paused .t,#timer.rest.paused .bar{opacity:.5}
/* work timer (issue #16): the same bar doing the opposite job — outlined and tinted so a
   glance tells "you are holding this" apart from "you are recovering". */
#timer.working{box-shadow:inset 0 0 0 var(--hair) var(--acc),0 12px 34px -8px rgba(0,0,0,.55)}
#timer.working .t{color:var(--acc-ink)}
/* The label is the exercise name, handed in already cased (exerciseNameText): a capitalize here
   would title-case German's own casing too. */
#timer.working .lbl{display:block}
/* A hold's label is the exercise name, so there the clock side takes the room and its two
   buttons keep theirs; the time itself still never shrinks (the label adds no minimum). */
#timer.working .tclock{flex:1 1 0;min-width:auto}
#timer.working .acts{flex:none}
/* Docked on the workout screen: edge to edge, flush with the bottom, the home indicator's inset
   inside it. */
body.no-tabbar #timer{
  inset-inline-start:0;inset-inline-end:0;bottom:0;
  border-radius:var(--r-xl) var(--r-xl) 0 0;padding:14px 14px calc(10px + var(--sab));
  box-shadow:inset 0 var(--hair) 0 var(--raised-line),0 -10px 30px -14px rgba(0,0,0,.55);
}
body.no-tabbar #timer.working{box-shadow:inset 0 var(--hair) 0 var(--acc),0 -10px 30px -14px rgba(0,0,0,.55)}
@media (max-width:399px){
  #timer .acts{gap:4px}
  #timer .acts .adj{padding-inline:6px;gap:1px}
  #timer .acts .pause,#timer .acts .pause-slot{padding-inline:10px}
  #timer .acts .skip{padding-inline:10px}
}
@media (max-width:359px){
  body.no-tabbar #timer,#timer{padding-inline:10px}
  #timer .t{font-size:1.5625rem}
  #timer .acts .skip{min-width:0}
}
/* Timed holds that run themselves (lib/auto-holds.js): the chain's controls are a second row
   under the clock (RestTimer.jsx AutoRow), three equal buttons a thumb finds mid-plank. Labels
   give way before the buttons do, so a long language on a 320 px phone still gets three targets. */
#timer.auto{flex-wrap:wrap;row-gap:10px}
#timer .autorow{flex:1 0 100%;display:flex;gap:6px;min-width:0}
#timer .autorow .btn{flex:1 1 0;min-width:0;min-height:44px;background:var(--surface-2);color:var(--label)}
#timer .autorow .btn:active{background:var(--surface-3)}
#timer .autorow .btn > span{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#timer .autorow.next{align-items:center}
#timer .autorow.next .up{flex:1 1 auto;min-width:0;font-size:var(--fs-footnote);color:var(--label-2);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#timer .autorow.next .btn{flex:none}
/* The count-in: a big number in the accent, which pops on each second (still under reduced motion). */
#timer.countin{box-shadow:inset 0 0 0 var(--hair) var(--acc),0 12px 34px -8px rgba(0,0,0,.55)}
body.no-tabbar #timer.countin{box-shadow:inset 0 var(--hair) 0 var(--acc),0 -10px 30px -14px rgba(0,0,0,.55)}
#timer.countin .tclock{flex:1 1 0;min-width:0}
#timer.countin .t{font-size:2.5rem;color:var(--acc-ink);animation:countpop .35s var(--ease)}
#timer.countin .lbl{display:block}
#timer.countin.paused .t,#timer.countin.paused .bar,#timer.working.paused .t,#timer.working.paused .bar{opacity:.5}
#timer.countin.paused .t{animation:none}
@keyframes countpop{from{transform:scale(1.25)}to{transform:none}}
@media (max-width:359px){
  #timer .autorow{gap:4px}
  #timer .autorow .btn{padding-inline:6px;gap:3px}
  #timer.countin .t{font-size:2.125rem}
}

/* ---------------------------------------------------------------- modal -- */
#modal-root{position:fixed;inset:0;z-index:100;display:none}
#modal-root.open{display:block}
/* The sheet takes the focus when it opens (Modals.jsx); it is not a control, so no ring around it. */
.sheet:focus-visible,.center:focus-visible{outline:none}
.mback{
  position:absolute;inset:0;background:rgba(0,0,0,.4);
  -webkit-backdrop-filter:blur(2px);backdrop-filter:blur(2px);
  touch-action:none;overscroll-behavior:none;
}
.sheet{
  position:absolute;inset-inline-start:0;inset-inline-end:0;bottom:0;background:var(--bg-el);
  border-radius:var(--r-xl) var(--r-xl) 0 0;
  padding:8px 18px calc(20px + var(--sab));
  /* A tall sheet stops short of the status bar / Dynamic Island: every cap carries the top
     safe-area inset, which the layout viewport does not (viewport-fit=cover). */
  max-height:90vh;max-height:min(90vh,calc(100dvh - var(--sat) - 8px - var(--native-kb,0px)));
  /* overflow-y:auto alone makes overflow-x auto as well, so one child wider than the sheet (the
     iOS 27 date input, #809) turned into a sideways scrollbar. A sheet only ever scrolls down. */
  overflow-y:auto;overflow-x:hidden;scroll-padding-bottom:calc(20px + var(--sab));
  animation:sheetup .34s var(--ease);
  overscroll-behavior:contain;touch-action:pan-y;will-change:transform;
}
/* A sheet with a field (.picker-search) or marked .kb-lift (the connect sheet) stands on the
   keyboard instead of letting the system scroll the pinned page to reach the field: see
   lib/use-sheet-keyboard.js for the two variables. */
.sheet:has(.picker-search),.sheet:has(.kb-lift){
  bottom:max(var(--picker-keyboard-bottom,0px),var(--native-kb,0px));
  /* with the keyboard up the sheet is capped by the visual viewport — which still starts
     under the notch, hence the inset here too */
  max-height:min(90vh,calc(100dvh - var(--sat) - 8px - var(--native-kb,0px)),calc(var(--picker-visual-height,100vh) - var(--sat) - 8px));
}
/* Android 15: the window is not resized for the soft keyboard, the app passes the height it
   covers as --native-kb instead (MainActivity.keyboardScript, lib/native-keyboard.js). Every
   sheet stands on the keyboard, and its foot drops the navigation-bar inset, which the keyboard
   already covers. Older Android versions resize the window and never set the variable. */
:root[data-native-kb] .sheet{
  bottom:max(var(--picker-keyboard-bottom,0px),var(--native-kb,0px));
  padding-bottom:20px;scroll-padding-bottom:20px;
}
:root[data-theme="light"] .sheet{background:var(--bg)}
@keyframes sheetup{from{transform:translateY(100%)}to{transform:none}}
.sheet .grab{width:36px;height:5px;border-radius:99px;background:var(--label-4);margin:6px auto 14px}
.sheet h3{font-size:var(--fs-title3);font-weight:600;letter-spacing:-.021em;margin-bottom:14px}
.picker-search{
  position:sticky;top:0;z-index:2;margin-bottom:0;padding-bottom:10px;
  background:var(--bg-el);
}
:root[data-theme="light"] .picker-search{background:var(--bg)}
/* The swap picker's way to the Coach (#1003): full width above the lists, the accent on its icon. */
.picker-coach{width:100%;margin:0 0 10px}
.picker-coach .icn{color:var(--acc-ink)}
/* Per gym (#988): the brand field under its label, full width inside the grouped row. */
.gym-brand-row .lrow-m{gap:6px}
.gym-brand-row .field{width:100%;background:var(--surface-3)}
.gym-brand-row{padding-block:12px}
/* The Backups sheet's one-tap suggestions (#1003): a row's breathing room, the kit line capitalised. */
.backup-suggest{padding-block:10px}
.backup-suggest .lrow-s::first-letter{text-transform:uppercase}
.center{
  position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);
  width:min(84vw,300px);background:var(--surface-raised);border-radius:var(--r-lg);padding:20px;
  max-height:calc(100dvh - 2*var(--sat) - 24px);overflow-y:auto;
  box-shadow:inset 0 0 0 var(--hair) var(--raised-line),0 20px 60px -12px rgba(0,0,0,.5);
  animation:pop .28s var(--ease);
}
:root[data-theme="light"] .center{background:#fff}
/* a dialog with real content in it (the workout summary) takes the width of the phone */
.center.wide{width:min(94vw,440px);padding:18px}
.fin-x{position:sticky;top:0;z-index:2;height:0;display:flex;justify-content:flex-end}
.fin-x .iconbtn{margin:-6px -6px 0 0}
/* a dialog with a field centres in what the Android 15 keyboard leaves */
:root[data-native-kb] .center{
  top:calc((100% - var(--native-kb)) / 2);
  max-height:calc(100dvh - var(--native-kb) - 2*var(--sat) - 24px);
}
@keyframes pop{from{transform:translate(-50%,-50%) scale(.94);opacity:0}to{transform:translate(-50%,-50%) scale(1);opacity:1}}

/* --- RIR/RPE conversion table (effort help sheet) ---
   The two scales only click when you see them side by side, so the numbers get fixed-width
   tabular columns you can read straight down, and the words take whatever is left. Built out
   of the same grouped-list parts as the rest of the app (surface fill, inset hairlines) rather
   than a real <table>, so it inherits the card look and wraps properly on a narrow phone. */
.efftbl{background:var(--surface);border-radius:var(--r-lg);overflow:hidden;margin:14px 0 12px}
.efftbl .r{display:flex;align-items:center;gap:10px;padding:10px 14px;position:relative}
.efftbl .r+.r::before{
  content:'';position:absolute;inset-inline-start:14px;inset-inline-end:0;top:0;height:var(--hair);background:var(--sep);
}
.efftbl .n{
  width:36px;flex:none;text-align:center;font-size:var(--fs-body);font-weight:600;
  letter-spacing:-.02em;font-variant-numeric:tabular-nums;
}
.efftbl .f{flex:1;min-width:0;font-size:var(--fs-subhead);color:var(--label-2);line-height:1.3}
/* the header names the columns without competing with them */
.efftbl .hd{background:var(--surface-2);padding-top:8px;padding-bottom:8px}
.efftbl .hd .n,.efftbl .hd .f{
  font-size:var(--fs-caption2);font-weight:600;letter-spacing:.05em;text-transform:uppercase;
  color:var(--label-3);
}
/* the row a working set usually lands on — the anchor the others are read against */
.efftbl .r.on{background:var(--acc-soft)}
.efftbl .r.on .n{color:var(--acc-ink)}
.efftbl .r.on .f{color:var(--label)}

/* --- glyph picker (replaces the emoji grid) --- */
.glyph-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:9px}
.glyph-cell{
  aspect-ratio:1;border-radius:13px;background:var(--surface);
  display:flex;align-items:center;justify-content:center;font-size:1.5rem;
  color:var(--label);transition:background var(--fast),color var(--fast),transform var(--fast);
}
.glyph-cell:active{transform:scale(var(--press-scale-sm))}
.glyph-cell.on{background:var(--acc);color:var(--on-acc)}
/* Settings → Icons → Streak flame / freeze (components/StreakIconPicker.jsx). Each icon cell is
   drawn in the colour it will have, so the grid previews the tint too; the picked one gets a ring
   in that colour rather than the accent fill, which would hide it. */
.sip-val{display:inline-flex;font-size:var(--fs-title3);color:var(--frost)}
.sip-val .frz-g .icn{--icon-stroke:2}
.sip-preview{display:grid;gap:10px;padding:14px;border-radius:var(--r-lg);background:var(--surface)}
.sip-p-line{display:flex;align-items:center;gap:8px;font-size:var(--fs-callout)}
.sip-p-line .flame{font-size:var(--fs-title2)}
.sip-p-line .streak-freezes{margin-inline-start:auto;font-size:var(--fs-caption)}
.sip-p-week{display:grid;grid-template-columns:repeat(7,1fr) 26px;gap:5px}
.sip-p-week .cal-d{aspect-ratio:1;font-size:var(--fs-footnote);color:var(--label-2)}
.sip-p-week .cal-wk{font-size:var(--fs-subhead);cursor:default}
.sip-cap{margin:8px 2px 0}
.sip-h{margin:18px 2px 8px}
.sip-cell{color:var(--sip-c,var(--label))}
.sip-cell .icn{--icon-stroke:2}
:root[data-theme="light"] .sip-cell{color:var(--sip-cl,var(--label))}
.sip-cell.on{background:var(--surface-2);color:var(--sip-c,var(--label));box-shadow:inset 0 0 0 2px var(--sip-c,var(--acc))}
.sip-emoji{display:grid;grid-template-columns:repeat(8,1fr);gap:6px;margin-bottom:10px}
.sip-e{font-size:var(--fs-title2);border-radius:11px}
.sip-e.on{box-shadow:inset 0 0 0 2px var(--acc)}
.sip-bad{margin-top:6px;color:var(--red-ink)}

/* --- machine cards (#923, components/MachinePicker.jsx) ---
   One card per kind of machine: an equipment icon, the name and how many exercises it opens.
   Picked is said twice, by the fill and by the check, never by colour alone. */
.mk-gh{display:flex;align-items:center;gap:4px;margin:18px 0 8px}
.mk-gh h4.sec{flex:1;margin:0}
.mk-gb{padding:6px 10px;border-radius:var(--r-sm);font-size:var(--fs-footnote);color:var(--acc-ink);position:relative}
.mk-gb::before{content:'';position:absolute;inset:-6px -2px}
.mk-gb:disabled{color:var(--label-3)}
.mk-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:8px}
.mk-card{
  display:flex;align-items:center;gap:10px;min-height:60px;padding:10px 10px 10px 12px;text-align:start;
  border-radius:var(--r-card);background:var(--surface);color:var(--label);
  transition:background var(--fast),color var(--fast),transform var(--fast) var(--ease);
}
.mk-card:active{transform:scale(var(--press-scale-sm))}
.mk-card:focus-visible{outline:2px solid var(--acc);outline-offset:2px}
.mk-ic{flex:none;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;
  background:var(--surface-2);color:var(--label-2);font-size:1.125rem;transition:background var(--fast),color var(--fast)}
.mk-tx{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
.mk-n{font-size:var(--fs-subhead);font-weight:500;line-height:1.25;overflow-wrap:anywhere}
.mk-c{font-size:var(--fs-caption);color:var(--label-2)}
.mk-ck{flex:none;width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;
  box-shadow:inset 0 0 0 1.5px var(--label-4);font-size:.875rem}
.mk-card.on{background:var(--acc-soft)}
.mk-card.on .mk-ic{background:var(--acc-soft);color:var(--acc-ink)}
.mk-card.on .mk-ck{background:var(--acc);color:var(--on-acc);box-shadow:none}
.mk-foot{position:sticky;bottom:0;padding:12px 0 4px;margin-top:12px;background:var(--bg-el)}
:root[data-theme="light"] .mk-foot{background:var(--bg)}
.iconbtn.mk-not{color:var(--label-3);padding:8px;margin:-8px 0}
.iconbtn.mk-not:active{color:var(--label)}
/* In the card view it sits on the picture, under the quick action (or in its place in the Library). */
.ex-grid .item>.mk-not{position:absolute;top:54px;inset-inline-end:14px;width:32px;height:32px;margin:0;padding:7px;border-radius:50%;background:var(--surface);color:var(--label-2)}
@media (prefers-reduced-motion:reduce){.mk-card,.mk-ic{transition:none}.mk-card:active{transform:none}}

/* --- big weight readout --- */
.bwstep{display:flex;align-items:center;justify-content:center;gap:18px;margin:14px 0 6px}
.bw-pm{
  width:46px;height:46px;border-radius:50%;background:var(--surface);flex:none;
  color:var(--label);display:flex;align-items:center;justify-content:center;font-size:1.1875rem;
  transition:background var(--fast),transform var(--fast);--icon-stroke:2.2;
}
.bw-pm:active{transform:scale(var(--press-scale-sm))}
.bw-read{
  font-size:3.25rem;font-weight:600;letter-spacing:-.035em;min-width:158px;text-align:center;
  font-variant-numeric:tabular-nums;line-height:1;
}
.bw-read .u{font-size:1.1875rem;color:var(--label-2);font-weight:400;letter-spacing:-.01em}
.bw-read .num{
  display:inline-block;vertical-align:baseline;background:none;border:none;outline:none;
  padding:0;margin:0;color:inherit;font:inherit;letter-spacing:inherit;
  font-variant-numeric:tabular-nums;text-align:center;cursor:text;
  -moz-appearance:textfield;appearance:textfield;
}

/* --------------------------------------------------------------- charts -- */
.chart{width:100%;overflow:hidden}
.chart svg{display:block;width:100%;height:auto}
.chart-i{position:relative;touch-action:pan-y}
/* left/top are written by LineChart after measuring the label, so it can never be
   pushed under the `.chart` clip at either edge — hence no offset here. */
.ctip{
  position:absolute;left:0;top:0;background:var(--surface-raised);
  border-radius:8px;padding:4px 10px;font-size:var(--fs-caption);font-weight:500;white-space:nowrap;
  max-width:calc(100% - 8px);overflow:hidden;text-overflow:ellipsis;
  pointer-events:none;box-shadow:inset 0 0 0 var(--hair) var(--raised-line),0 6px 18px -4px rgba(0,0,0,.4);
}

/* --- activity heatmap --- */
.hm-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:none;padding-bottom:2px}
.hm-wrap::-webkit-scrollbar{display:none}
.hm-months{display:flex;margin-inline-start:28px;margin-bottom:5px}
/* Month names and the legend are read, not decoration: --label-3 was 1.7:1 on a light card (QA 1.4.5). */
.hm-months span{flex:none;width:14px;font-size:var(--fs-caption2);color:var(--label-2);white-space:nowrap;overflow:visible}
.hm-body{display:flex}
.hm-days{display:flex;flex-direction:column;gap:3px;flex:none;width:28px}
.hm-days span{height:11px;font-size:.625rem;color:var(--label-2);line-height:11px}
.hm-grid{display:flex;gap:3px}
.hm-col{display:flex;flex-direction:column;gap:3px}
.hm-c{width:11px;height:11px;border-radius:3px;background:var(--surface-2);flex:none}
.hm-c.l1{background:linear-gradient(var(--acc-line),var(--acc-line)),var(--surface-2);background:color-mix(in srgb,var(--acc) 30%,var(--surface-2))}
.hm-c.l2{background:var(--acc);background:color-mix(in srgb,var(--acc) 55%,var(--surface-2))}
.hm-c.l3{background:var(--acc);background:color-mix(in srgb,var(--acc) 78%,var(--surface-2))}
.hm-c.l4{background:var(--acc)}
.hm-c.today{box-shadow:0 0 0 1.5px var(--acc)}
.hm-c.future{opacity:.3}
.hm-c.noted{box-shadow:inset 0 0 0 1.5px var(--indigo)}
.hm-legend{
  display:flex;align-items:center;gap:4px;justify-content:flex-end;margin-top:9px;
  font-size:var(--fs-caption2);color:var(--label-2);
}
.hm-legend .hm-c{width:10px;height:10px}

/* "Share as image" (#453): the card as it will be sent, at the sheet's width. The placeholder
   holds a portrait card's shape so nothing below it jumps when the picture lands. */
.share-card{margin:0 auto 14px;max-width:420px}
.share-card img{display:block;width:100%;max-height:56vh;object-fit:contain;border-radius:16px;box-shadow:0 6px 24px rgba(0,0,0,.28)}
.share-card-ph{aspect-ratio:4/5;max-height:56vh;margin:0 auto;border-radius:16px;background:var(--surface-2);display:flex;align-items:center;justify-content:center;text-align:center;padding:16px}
.share-card.share-story .share-card-ph{aspect-ratio:9/16;max-height:52vh}
.share-card.share-square .share-card-ph{aspect-ratio:1/1;max-height:52vh}
.share-card img{max-height:52vh}
.share-opts{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px}
.share-opts .seg{flex:1 1 140px;min-width:0}
/* The workout share sheet (components/ShareWorkout.jsx, 1.4.5): the card is a live canvas, scaled
   to the sheet. A sticker sits on a checkerboard, the usual way to say "this part is see-through".
   With a photo behind it the canvas takes the finger (drag, pinch), so the sheet must not scroll. */
.sharew-stage{display:flex;justify-content:center;margin:0 auto 14px;max-width:420px}
.sharew-canvas{display:block;max-width:100%;max-height:52vh;width:auto;height:auto;border-radius:18px;
  box-shadow:0 10px 30px rgba(0,0,0,.30),0 0 0 .5px var(--sep);background:var(--surface-2)}
.sharew-stage.is-sticker .sharew-canvas{width:100%;max-height:40vh;object-fit:contain;
  background:repeating-conic-gradient(var(--surface-2) 0 25%,var(--surface) 0 50%) 0 0/20px 20px}
.sharew-stage.can-move .sharew-canvas{touch-action:none;cursor:grab}
.sharew-stage.can-move .sharew-canvas:active{cursor:grabbing}
.sharew-tpl{margin-bottom:10px}
.sharew-hint{margin:2px 2px 12px;text-wrap:pretty}
.sharew-photo{margin-bottom:4px}
.sharew-pick{display:flex;gap:8px;overflow-x:auto;padding:2px 2px 8px;scrollbar-width:none;overscroll-behavior-x:contain}
.sharew-pick::-webkit-scrollbar{display:none}
.sharew-thumb,.sharew-add{flex:none;width:72px;height:72px;border-radius:14px;overflow:hidden;background:var(--surface-2);
  transition:transform var(--fast) var(--ease),box-shadow var(--fast)}
.sharew-thumb:active,.sharew-add:active{transform:scale(var(--press-scale-card))}
.sharew-thumb .thumb{width:100%;height:100%;object-fit:cover;border-radius:0}
.sharew-thumb.on{box-shadow:0 0 0 3px var(--acc) inset}
.sharew-add{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;padding:6px;
  font-size:var(--fs-caption2);color:var(--label-2);line-height:1.15;text-align:center}
.sharew-add .icn{width:24px;height:24px;color:var(--acc-ink)}
.sharew-add:disabled,.sharew-thumb:disabled{opacity:.5}
.sharew-zoom{display:flex;align-items:center;gap:6px;margin:2px 0 0}
.sharew-zoom .sld{flex:1;min-width:0}
.sharew-zoom .btn{flex:none;width:44px;height:44px;padding:0;justify-content:center}
.sharew .share-opts{flex-direction:column}
.sharew .share-opts .seg{flex:none}
.sharew-h{margin:2px 2px 8px}
.sharew-actions{display:flex;gap:10px}
.sharew-actions .btn{flex:1;min-width:0;justify-content:center}
.sharew-colors{display:flex;flex-direction:column;gap:10px;margin:2px 0 14px}
.sharew-swatches{display:flex;flex-wrap:wrap;gap:8px;padding:2px 0 4px}
.sharew-swatches::-webkit-scrollbar{display:none}
.sharew-sw{flex:none;position:relative;display:inline-flex;align-items:center;gap:8px;min-height:36px;padding:0 12px 0 8px;border-radius:999px;
  background:var(--surface-2);color:var(--label-2);font-size:var(--fs-footnote);white-space:nowrap;
  transition:transform var(--fast) var(--ease),box-shadow var(--fast)}
.sharew-sw:active{transform:scale(var(--press-scale-sm))}
.sharew-sw.on{box-shadow:0 0 0 2px var(--acc) inset;color:var(--label);font-weight:500}
.sharew-dot{width:20px;height:20px;border-radius:50%;flex:none;box-shadow:0 0 0 1px var(--raised-line) inset;background:var(--surface-3)}
.sharew-dot.is-auto{background:linear-gradient(135deg,var(--label) 0 50%,var(--bg) 50% 100%)}
.sharew-dot.is-clear{background:repeating-conic-gradient(#8e8e93 0 25%,#d1d1d6 0 50%) 0 0/10px 10px}
.sharew-stage.is-clear .sharew-canvas{background:repeating-conic-gradient(var(--surface-2) 0 25%,var(--surface) 0 50%) 0 0/20px 20px}
.sharew-dot.is-custom:not([style]){background:conic-gradient(#ff453a,#ffd60a,#30d158,#64d2ff,#bf5af2,#ff453a)}
.sharew-cpick{position:absolute;inset:0;opacity:0;width:100%;height:100%;cursor:pointer;border:0;padding:0}
.sharew-fit{margin-top:-8px}
.sharew-fit.warn{color:var(--orange)}
.sharew-els .chip.cut{display:inline-flex;align-items:center;box-shadow:0 0 0 1px var(--orange) inset;color:var(--orange);gap:6px}
.sharew-els .chip.cut .icn{width:15px;height:15px}
.sharew-els,.folder-chips{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}
.folder-chips{margin-top:10px}
/* On reads as a quiet tint of the accent, off as plain and dimmed: eleven solid green pills
   shouted louder than the card they configure. */
.sharew-els .chip,.folder-chips .chip{background:var(--surface-2);color:var(--label-2);text-transform:none;min-height:36px}
.sharew-els .chip.on,.folder-chips .chip.on{background:var(--surface-3);background:color-mix(in srgb,var(--acc) 20%,transparent);color:var(--acc-ink);font-weight:500}
@media (prefers-reduced-motion:reduce){.sharew-thumb,.sharew-add{transition:none}}
/* The finish summary's way out and its Share, side by side right under the numbers. */
.fin-actions{display:flex;gap:10px}
.fin-actions .btn{width:auto;flex:none}
.fin-actions .btn:first-child{flex:1 1 auto;min-width:0}
/* --- muscle map --- */
/* Reuses the .hm-c level ramp above, so one accent scale means one thing app-wide. */
/* An untrained muscle is derived from the text colour rather than a fixed surface, so
   the body keeps the same contrast in both themes — pinned to --surface-2 it was all
   but invisible on a white card. */
.bodymap{
  display:flex;gap:6px;justify-content:center;align-items:flex-start;
  --bm-base:color-mix(in srgb,var(--label) 11%,var(--surface));
}
.bm-v{flex:1;min-width:0;height:auto;max-height:min(46vh,340px)}
.bm-ph{height:200px}                       /* holds the space while the geometry loads */
/* The thumbnail beside a routine's name (components/MiniBodyMap.jsx): front and back, row height. */
.bm-mini-wrap{flex:none;display:flex}
.bodymap.bm-mini{gap:2px;--bm-base:color-mix(in srgb,var(--label) 26%,var(--surface))}
.bodymap.bm-mini .bm-v{flex:none;height:46px;width:auto;max-height:none}
.bodymap.bm-mini .bm-ph{height:46px;width:44px}
.bodymap.bm-mini .bm-sil{fill:color-mix(in srgb,var(--label) 34%,var(--surface))}
.bodymap.bm-mini .bm-v path{stroke-width:3}
/* The live session's body (#670, components/SessionMuscles.jsx): at the end of the exercise
   chips, and no taller than their 37px row, so it moves nothing in any layout. */
.iconbtn.whdr-map{width:auto;height:32px;padding:0 2px;border-radius:10px}
.wchips-row{display:flex;align-items:center;gap:4px}
.wchips-row>.wchips{flex:1;min-width:0}
.whdr-map .bodymap.bm-mini{gap:1px}
.whdr-map .bodymap.bm-mini .bm-v{height:30px}
.whdr-map .bodymap.bm-mini .bm-ph{height:30px;width:29px}
/* Still to come is a whisper of the accent, so the worked muscles (l3, l4) stand out from it. */
.bm-session .bm-m.l1{fill:color-mix(in srgb,var(--acc) 20%,var(--bm-base))}
.sm-legend .hm-c.l1{background:linear-gradient(var(--acc-soft),var(--acc-soft)),var(--surface-2);background:color-mix(in srgb,var(--acc) 20%,var(--surface-2))}
.mrow .v.sess{min-width:64px;font-variant-numeric:tabular-nums;white-space:nowrap}
.sm-legend{justify-content:center;gap:6px;margin:10px 0 6px}
.sm-legend .hm-c:not(:first-child){margin-inline-start:8px}
.bm-sil{fill:color-mix(in srgb,var(--label) 18%,var(--surface))}
.bm-m{fill:var(--bm-base);transition:fill var(--med) var(--ease)}
.bm-m.l1{fill:color-mix(in srgb,var(--acc) 32%,var(--bm-base))}
.bm-m.l2{fill:color-mix(in srgb,var(--acc) 56%,var(--bm-base))}
.bm-m.l3{fill:color-mix(in srgb,var(--acc) 78%,var(--bm-base))}
.bm-m.l4{fill:var(--acc)}
/* Fatigue view: attention ramp - fatigued muscles highlighted (owner tweak 2026-08-06) */
.hm-fatigue .bm-m.l4{fill:var(--red)}
.hm-fatigue .bm-m.l3{fill:var(--orange)}
.hm-fatigue .bm-m.l2{fill:var(--yellow)}
.hm-fatigue .bm-m.l1{fill:color-mix(in srgb,var(--yellow) 32%,var(--bm-base))}
/* Safari before 16.2 (the iOS app goes back to 15.5) has no color-mix(). Most declarations that
   mix have a plain one in front of them for it (color-mix-fallback.test.js keeps it that way), but
   two kinds cannot: a custom property (the mixed one parses, then fails where it is used) and a
   fill or a color, whose plain twin the CSS minifier drops as a duplicate. Those get their
   stand-ins here, after the rules they stand in for; lib/accent.js sets the accent's tints exactly. */
@supports not (color: color-mix(in srgb, red 50%, blue)) {
  :root{--acc-soft:var(--label-4);--acc-line:var(--label-3)}
  .bodymap{--bm-base:var(--surface-2)}
  .bodymap.bm-mini{--bm-base:var(--surface-3)}
  .bodymap.bm-mini .bm-sil{fill:var(--surface-3)}
  .bm-session .bm-m.l1{fill:var(--acc-soft)}
  .bm-sil{fill:var(--surface-3)}
  .bm-m.l1{fill:var(--acc-line)}
  .bm-m.l2{fill:var(--acc)}
  .bm-m.l3{fill:var(--acc)}
  .hm-fatigue .bm-m.l1{fill:rgba(255,214,10,0.32)}
}
.hm-fatigue .hm-c.l4{background:var(--red)}
.hm-fatigue .hm-c.l3{background:var(--orange)}
.hm-fatigue .hm-c.l2{background:var(--yellow)}
/* Strength view: top band pops gold (owner tweak 2026-08-06) */
.hm-strength .bm-m.l4{fill:var(--yellow);filter:drop-shadow(0 0 1.5px var(--yellow))}
.hm-strength .hm-c.l4{background:var(--yellow)}

.bm-m.sel{stroke:var(--label);stroke-width:7}
.bodymap.tappable .bm-m{cursor:pointer}
.bodymap.tappable .bm-m:focus-visible{outline:none;stroke:var(--label);stroke-width:7;filter:drop-shadow(0 0 2px var(--surface))}
/* A hairline in the surface colour separates neighbouring muscles; the artwork has no
   outline path of its own, so without this the body reads as one flat blob. */
.bm-v path{stroke:var(--surface);stroke-width:2.5;stroke-linejoin:round}

.mrow{display:flex;align-items:center;gap:9px;padding:5px 0}
.mrow .nm{flex:1;min-width:0;font-size:.875rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.mrow .bar{width:74px;height:5px;border-radius:3px;background:var(--surface-2);flex:none;overflow:hidden}
.mrow .bar i{display:block;height:100%;background:var(--acc);border-radius:3px}
.mrow .v{font-size:var(--fs-caption);color:var(--label-2);min-width:52px;text-align: end;flex:none}
/* The Week view's "done/planned · %" (#573): wider than a set count, and as wide on every row, so
   the bars line up the way they do in 30d, 90d and All. coach.css has a `.cmp` of its own (the
   Coach's comparison rows) with a rule line and padding, loaded on every page: reset both here. */
.mrow .v.cmp{min-width:92px;font-variant-numeric:tabular-nums;white-space:nowrap;border-top:none;padding:0}
/* Selected-muscle fatigue detail: the legend's three bands as one bar, the value above
   its marker, the 0–100% endpoints under it and each zone named beneath itself. Ready is
   the map's unshaded base, so the left zone stays neutral; margins leave room for the
   value bubble above the bar. */
.fname{font-size:.875rem;padding:5px 0 0}
.fbarwrap{position:relative;height:8px;margin-top:20px}
.fbar{position:relative;display:flex;height:8px;border-radius:4px;overflow:hidden;background:var(--surface-2)}
.fbar .zone{height:100%}
.fbar .zone.ready{width:25%;background:var(--surface-3);background:color-mix(in srgb,var(--label) 14%,var(--surface-2))}
.fbar .zone.recovering{width:25%;background:var(--yellow)}
.fbar .zone.fatigued{width:50%;background:var(--red)}
.fbarwrap .knob{position:absolute;top:-3px;bottom:-3px;width:3px;border-radius:2px;background:var(--label);box-shadow:0 0 0 1.5px var(--surface);pointer-events:none}
.fbarwrap .fval{position:absolute;bottom:100%;margin-bottom:3px;transform:translateX(-50%);font-size:var(--fs-caption2);font-weight:600;color:var(--label);white-space:nowrap;pointer-events:none}
[dir="rtl"] .fbarwrap .fval{transform:translateX(50%)}
.fends{display:flex;justify-content:space-between;font-size:.625rem;color:var(--label-3);margin-top:3px}
.fzones{display:flex;font-size:.625rem;color:var(--label-3);line-height:1.2}
/* A zone is a quarter of the bar, 64px on a 320px phone: "Восстанавливается" or "En
   recuperación" don't fit and were cut to "Восстанав…". A name may spill past its zone instead,
   centred on it, and Ready starts at the bar's start so the middle one has room on both sides. */
.fzones .z{display:flex;justify-content:center;white-space:nowrap}
.fzones .z.ready{justify-content:flex-start}
.fzones .z.ready{width:25%}
.fzones .z.recovering{width:25%}
.fzones .z.fatigued{width:50%}
/* A headline number inside a card — tile weight without a tile around it, for the pair of
   readings at the top of the effort card. */
.stat-v{font-size:1.625rem;font-weight:600;letter-spacing:-.026em;line-height:1.1}
.mchips{display:flex;flex-wrap:wrap;gap:6px;margin-top:4px}
/* The import summary's "Check and choose" (components/ImportChoices.jsx, #931 #849). Closed it is
   one row like a menu item; open, the dates, two switches and one row per exercise name. */
.imp-choices{margin:4px 0 14px}
.imp-choices-h{color:var(--label)}
.imp-choices-h .tt,.imp-choices-h .ss{display:block}
.imp-choices-b{padding:0 2px}
.imp-dates{gap:8px;flex-wrap:wrap;justify-content:flex-start}
.imp-dates .timef.datef{margin:0;min-height:44px}
.imp-switches{margin-top:14px}
.imp-switch{gap:12px;padding:8px 2px;font-size:var(--fs-callout)}
.imp-names{gap:6px}
.imp-name{min-height:56px}
.imp-name.is-off .item-open{opacity:.5}
.imp-name .imp-sets{flex:none;font-variant-numeric:tabular-nums}
.imp-pick{margin-inline-start:6px;vertical-align:1px}
.mchip{font-size:var(--fs-caption);padding:4px 9px;border-radius:99px;background:var(--surface-2);color:var(--label-2)}
/* Untrained muscles are an invitation, not an alarm (stats redesign): the chip in the quiet fill
   with the full ink, as any other chip; the words say what it is. */
.mchip.miss{background:var(--surface-2);color:var(--label)}
button.mchip{border:none;font:inherit;font-size:var(--fs-caption);cursor:pointer}
/* "Exercises ›" on an untrained muscle picked on the map (#553), at the end of its row. On a
   narrow phone the row has no room for it (the name shrank to nothing at 320 and 360px, and the
   Russian chip poked out of the card), so it wraps to a line of its own, still at the end; the
   name keeps enough width to be read. The ::after stretches the tap area to 33px without making
   the chip look any bigger. */
.mchip.mfind{flex:none;display:inline-flex;align-items:center;gap:2px;padding-inline-end:6px;position:relative}
.mchip.mfind::after{content:"";position:absolute;inset:-5px 0}
.mrow.has-find{flex-wrap:wrap;row-gap:4px}
.mrow.has-find .nm{flex-basis:0;min-width:64px}
.mrow.has-find .mfind{margin-inline-start:auto}

/* --- stat tiles --- */
.tiles{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px}
.tile{background:var(--surface);border-radius:var(--r-card);padding:14px}
.tile .l{
  color:var(--label-2);font-size:var(--fs-footnote);font-weight:400;letter-spacing:-.004em;
  text-transform:none;display:flex;align-items:center;gap:5px;
}
.tile .l .icn{font-size:.875rem;color:var(--label)}
.tile .v{font-size:1.625rem;font-weight:600;letter-spacing:-.026em;margin-top:5px;line-height:1.1}
/* a tile that holds a count beside other counts (import summaries, the finish sheet, admin): the body size, not the headline figure */
.tile .v.v-sm{font-size:var(--fs-body);letter-spacing:var(--ls-body)}
.tile.tappable:active{background:var(--press-fill)}
/* The week streak (components/Streak.jsx): the flame, best + freezes, the medals, the parties.
   Colours that carry meaning get a darker ink in the light theme, so a bar or a snowflake keeps
   3:1 against white where the system orange, green and cyan do not. --gold-ink is also every
   yellow that is text or a thin line elsewhere (the weight goal, effort, PR badges, warnings,
   favourites): the system yellow is 1.6:1 on white, so in the light theme those read as blank
   space (design review 1.4.5). Fills and tints keep --yellow. */
:root{
  --streak-ink:var(--orange); --win-ink:var(--green); --frost:#64d2ff; --frost-soft:rgba(100,210,255,.16);
  --flame-soft:rgba(255,159,10,.14); --flame-glow:rgba(255,138,31,.3);
  --gold-ink:var(--yellow);
  /* The status greens and oranges as text, a glyph or a thin bar (the set-vs-last arrows, the
     weekly-sets status, a level's steps): the system colours in the dark theme, a darker shade of
     the same hue in the light one, where #34c759 and #ff9500 are 2:1 on white (1.4.5 features
     pass). 4.5:1 on the page and on a card. Fills and tints keep --green / --orange. */
  --green-ink:var(--green); --orange-ink:var(--orange);
  /* Red as words (a form's problem line, Integrations pass): the system red in the dark theme;
     in the light one #ff3b30 is 3.3:1 on the sheet, so the red preset's readable shade. */
  --red-ink:var(--red);
  /* Teal as words (a gym pin, a recovery row's glyph): #30b0c7 is 2.4:1 on white in the light theme. */
  --teal-ink:var(--teal);
  /* Blue as words (an activity row's glyph, gm-hooks): #0a84ff is 3.6:1 on white in the light theme. */
  --blue-ink:var(--blue);
}
:root[data-theme="light"]{
  --streak-ink:#e06a00; --win-ink:#1a7f37; --frost:#0a7fc4; --frost-soft:rgba(10,127,196,.12);
  --flame-soft:rgba(255,149,0,.12); --flame-glow:rgba(224,106,0,.22);
  --gold-ink:#8f5e00;
  --green-ink:#1a7f37; --orange-ink:#a85200;
  --red-ink:#d70015;
  --teal-ink:#0e7490;
  --blue-ink:#0058c4;
}
/* The flame: a warm gradient with a light core; three gentle flickers when it appears, then still. */
.flame{display:inline-block;flex:none;overflow:visible;vertical-align:-.12em}
.flame-s1{stop-color:#ff4d1a} .flame-s2{stop-color:#ff8a1f} .flame-s3{stop-color:#ffc23d}
.flame-s4{stop-color:#ffd76a} .flame-s5{stop-color:#fff4cf}
.flame.out .flame-s1{stop-color:#8e8e93} .flame.out .flame-s2{stop-color:#a1a1a6} .flame.out .flame-s3{stop-color:#b8b8bd}
.flame.out .flame-s4{stop-color:#d1d1d6} .flame.out .flame-s5{stop-color:#e5e5ea}
.flame-o,.flame-i{transform-box:fill-box;transform-origin:50% 100%}
/* Your own flame or freeze (Settings → Icons, lib/streak-icons.js): an openGym icon in its own
   colour or the emoji itself, in the same 1em box. The tints around it come from its colour
   (App.jsx writes --streak-ink, --flame-soft, --frost, --frost-soft per theme). */
.flame-own,.frz-own{display:inline-grid;place-items:center;width:1em;height:1em;line-height:1;flex:none;vertical-align:-.12em}
.flame-own .icn,.frz-own .icn{width:1em;height:1em;--icon-stroke:2}
.flame-own.own-icon{color:var(--streak-ink)}
.flame-own.lit.own-icon .icn{filter:drop-shadow(0 0 .18em var(--flame-glow))}
.flame-own.out{color:var(--label-3)}
.flame-own.out .own-e{filter:grayscale(1);opacity:.5}
.own-e{font-size:.92em;font-style:normal}
.frz-own.own-icon{color:var(--frost)}
.frz-g{display:inline-grid;place-items:center}
.flame.lit .flame-o{animation:flame-sway 1.5s ease-in-out .2s 3}
.flame.lit .flame-i{animation:flame-core 1s ease-in-out .2s 4}
@keyframes flame-sway{0%,100%{transform:none}35%{transform:skewX(-3deg) scaleY(1.04)}70%{transform:skewX(2deg) scaleY(.97)}}
@keyframes flame-core{0%,100%{transform:none}50%{transform:scale(.9,1.1)}}
.streak-flame-wrap{position:relative;display:inline-flex}
.streak-num{display:flex;align-items:center;gap:6px;margin-top:6px;font-size:2.125rem;font-weight:700;letter-spacing:-.03em;line-height:1.05;font-variant-numeric:tabular-nums}
.streak-num .flame{font-size:.92em;vertical-align:0}
.streak-side{display:flex;flex-direction:column;align-items:flex-end;gap:6px;text-align:end}

/* Freezes: a snowflake in a round chip, filled when banked, outlined while still to earn. */
.streak-meta{display:inline-flex;align-items:center;gap:8px}
.streak-freezes{display:inline-flex;gap:3px;vertical-align:middle;font-size:var(--fs-caption2)}
.frz{display:inline-grid;place-items:center;width:1.6em;height:1.6em;border-radius:50%;color:var(--label-3);box-shadow:inset 0 0 0 1px var(--label-4)}
.frz .icn{font-size:1.05em}
.frz.on{color:var(--frost);background:var(--frost-soft);box-shadow:none;--icon-stroke:2}
.streak-freezes.big{font-size:.875rem;gap:4px}
.tile-freezes{margin-inline-start:8px;font-size:var(--fs-caption2)}

/* The medals: one per milestone, tiers bronze to legend; one still to earn is a dashed outline. */
.medal{display:inline-block;flex:none;overflow:visible}
.medal-ring{fill:none;stroke-width:1}
.medal-bronze .medal-rib{fill:#9a4f22} .medal-bronze .medal-disc{fill:#cd7f3e} .medal-bronze .medal-ring{stroke:#f2b27a} .medal-bronze .medal-star{fill:#f7cba3}
.medal-silver .medal-rib{fill:#6f7a88} .medal-silver .medal-disc{fill:#a9b3bf} .medal-silver .medal-ring{stroke:#eef2f6} .medal-silver .medal-star{fill:#f4f7fa}
.medal-gold .medal-rib{fill:#b06f12} .medal-gold .medal-disc{fill:#f2b81c} .medal-gold .medal-ring{stroke:#ffe58a} .medal-gold .medal-star{fill:#fff1b8}
.medal-platinum .medal-rib{fill:#2f6f86} .medal-platinum .medal-disc{fill:#78c9df} .medal-platinum .medal-ring{stroke:#dff6ff} .medal-platinum .medal-star{fill:#effbff}
.medal-legend .medal-rib{fill:#a82a0b} .medal-legend .medal-disc{fill:#ff6a2b} .medal-legend .medal-ring{stroke:#ffd36b} .medal-legend .medal-star{fill:#ffe9a8}
.medal-bronze .medal-rib-back{fill:#7a3c17} .medal-silver .medal-rib-back{fill:#566070} .medal-gold .medal-rib-back{fill:#8a560b}
.medal-platinum .medal-rib-back{fill:#235668} .medal-legend .medal-rib-back{fill:#821f07} .medal-locked .medal-rib-back{fill:var(--label-4);opacity:.7}
.medal-locked .medal-rib{fill:var(--label-4)}
.medal-locked .medal-disc{fill:none;stroke:var(--label-3);stroke-width:1.3;stroke-dasharray:2.4 2}
.medal-locked .medal-ring,.medal-locked .medal-star{display:none}
.streak-badges{display:grid;grid-template-columns:repeat(5,1fr);gap:6px;margin-top:14px}
.streak-badge{display:flex;flex-direction:column;align-items:center;gap:4px;min-width:0;padding:10px 0 8px;border-radius:12px;background:var(--surface-2);color:var(--label-2)}
.streak-badge-art{position:relative;display:inline-flex;font-size:1.75rem}
.streak-badge .lk{position:absolute;inset-inline-end:-4px;bottom:-1px;font-size:.875rem;padding:2px;border-radius:50%;background:var(--surface-2);color:var(--label-2);--icon-stroke:2}
.streak-badge .n{font-size:var(--fs-footnote);font-weight:600;font-variant-numeric:tabular-nums}
.streak-badge.got{color:var(--label)}
.streak-next{margin-top:14px}
/* Your level (lib/levels.js) on the streak card: the number in a soft tile, the bar to the next
   one beside it; the whole row opens the badges sheet. Pinned badges sit beside the profile
   picture, small and in a row, like pins on a jacket. */
.level-bar{display:flex;align-items:center;gap:12px;width:100%;margin-top:14px;padding:10px 12px;border:0;border-radius:var(--r);background:var(--surface);color:var(--label);font:inherit;text-align:start;cursor:pointer;touch-action:manipulation;transition:background var(--fast)}
.level-bar:active{background:var(--press-fill)}
.level-n{flex:none;display:grid;justify-items:center;min-width:44px;line-height:1}
.level-k{font-size:var(--fs-caption);color:var(--label-2)}
.level-n b{font-size:var(--fs-title2);font-weight:700;font-variant-numeric:tabular-nums;margin-top:2px;color:var(--streak-ink)}
.level-m{flex:1;min-width:0;display:grid}
.level-bar .chev{flex:none;color:var(--label-3)}
.lv-parts{display:flex;flex-wrap:wrap;gap:6px 14px}
.badge-pick{display:grid;grid-template-columns:repeat(auto-fill,minmax(132px,1fr));gap:8px}
.badge-opt{position:relative;display:flex;align-items:center;gap:10px;min-height:52px;padding:8px 12px;border:0;border-radius:var(--r);background:var(--surface);color:var(--label);font:inherit;font-size:var(--fs-footnote);text-align:start;cursor:pointer;touch-action:manipulation;transition:background var(--fast),box-shadow var(--fast)}
.badge-opt:active{background:var(--press-fill)}
.badge-opt.on{box-shadow:inset 0 0 0 2px var(--acc)}
.badge-opt-art{flex:none;font-size:1.625rem;display:inline-grid;place-items:center}
.badge-opt-t{min-width:0;line-height:var(--lh-small);text-wrap:pretty}
.badge-opt-pin{position:absolute;top:6px;inset-inline-end:6px;font-size:var(--fs-caption);color:var(--acc-ink)}
.badge-crown{display:inline-grid;place-items:center;color:var(--gold-ink)}
.pinned-badges{flex:none;display:inline-flex;gap:2px;font-size:var(--fs-title3);margin-inline-end:4px}
.streak-hint{margin-top:10px}
.streak-what{margin-top:2px}
.streak-how{display:flex;align-items:center;gap:6px;width:100%;min-height:44px;margin-top:8px;margin-bottom:-6px;padding:0;border:0;background:none;color:var(--acc-ink);font:inherit;font-size:var(--fs-subhead);text-align:start;cursor:pointer}
.streak-how .chev{margin-inline-start:auto;color:var(--label-3);font-size:.875rem}
.streak-how:active{opacity:.6}
.streak-frozen{display:flex;align-items:flex-start;gap:6px;margin-top:6px}
.streak-frozen .frz-g{flex:none;margin-top:2px;color:var(--frost)}

/* A progress bar (streak card, challenges): 8px, fully rounded, the fill clipped to the true ratio
   (no stub at zero) and sliding to a new value, from empty when it first appears. */
.pbar-t{display:flex;justify-content:space-between;align-items:baseline;gap:8px;margin-bottom:6px;color:var(--label-2)}
.pbar-n{flex:none;font-variant-numeric:tabular-nums}
.pbar{display:block;height:8px;border-radius:99px;background:var(--surface-2);overflow:hidden}
:root[data-theme="light"] .pbar{background:var(--surface-3)}
.pbar i{display:block;height:100%;border-radius:inherit;background:var(--streak-ink);
  clip-path:inset(0 calc((1 - var(--p, 0)) * 100%) 0 0 round 99px);transition:clip-path .7s cubic-bezier(.23,1,.32,1)}
@starting-style{.pbar i{clip-path:inset(0 100% 0 0 round 99px)}}
[dir="rtl"] .pbar i{clip-path:inset(0 0 0 calc((1 - var(--p, 0)) * 100%) round 99px)}
@starting-style{[dir="rtl"] .pbar i{clip-path:inset(0 0 0 100% round 99px)}}

/* The party: a warm banner in the card, its icon popping in on a burst of confetti (under 1.2 s). */
.streak-party{position:relative;display:flex;align-items:center;gap:12px;width:100%;margin-top:12px;padding:8px 14px 8px 8px;border:0;border-radius:16px;
  background:rgba(255,159,10,.14);color:var(--label);font:inherit;font-size:var(--fs-subhead);font-weight:600;line-height:1.3;letter-spacing:-.01em;text-align:start;cursor:pointer;
  animation:party-in .42s cubic-bezier(.23,1,.32,1) both;touch-action:manipulation}
[dir="rtl"] .streak-party{padding:8px 8px 8px 14px}
@media (hover:hover) and (pointer:fine){.streak-party:hover{background:rgba(255,159,10,.2)}.streak-party.gold:hover{background:rgba(255,214,10,.24)}}
.streak-party:active{transform:scale(var(--press-scale-card));transition:transform var(--fast) var(--ease)}
.streak-party.gold{background:rgba(255,214,10,.18)}
.streak-party.is-week{background:var(--flame-soft)}
.streak-party-icon{position:relative;flex:none;display:grid;place-items:center;width:42px;height:42px;border-radius:50%;background:var(--surface);font-size:1.875rem}
.streak-party-art{display:inline-flex;animation:party-pop .55s cubic-bezier(.34,1.56,.64,1) .08s both}
.streak-party-text{min-width:0;text-wrap:pretty}
.streak-party.still,.streak-party.still .streak-party-art{animation:none}
.streak-party .sparks,.burst{position:absolute;inset:50% auto auto 50%;pointer-events:none}
.burst i{position:absolute;width:4px;height:8px;margin:-4px -2px;border-radius:1.5px;background:var(--orange);opacity:0;animation:burst .9s cubic-bezier(.23,1,.32,1) .12s both}
.burst i:nth-child(3n+1){background:var(--acc)}
.burst i:nth-child(3n+2){background:var(--yellow)}
.burst i:nth-child(4n){width:5px;height:5px;margin:-2.5px;border-radius:50%}
.ch-party.gold .burst i:nth-child(3n+1){background:var(--yellow)}
@keyframes party-in{from{opacity:0;transform:translateY(8px) scale(.98)}to{opacity:1;transform:none}}
@keyframes party-pop{from{opacity:0;transform:scale(.6) rotate(-14deg)}to{opacity:1;transform:none}}
@keyframes burst{0%{opacity:1;transform:translate(0,0) rotate(0) scale(.5)}70%{opacity:1}100%{opacity:0;transform:translate(var(--dx),var(--dy)) rotate(var(--rot)) scale(1)}}
@media (prefers-reduced-motion: reduce){
  .flame.lit .flame-o,.flame.lit .flame-i,.streak-party,.streak-party-art,.burst i{animation:none}
  .pbar i{transition:none}
  .burst{display:none}
}

/* Monthly challenges (components/Challenges.jsx): Home's card, Stats' trophy shelf. */
.ch-head{display:flex;align-items:center;gap:10px;flex:1;min-width:0;padding:0;border:0;background:none;color:inherit;font:inherit;text-align:start;cursor:pointer}
.ch-head-t{display:flex;flex-direction:column;gap:1px;min-width:0;flex:1}
/* wraps rather than cut: on a 320px phone the fold and × left "This month's chall…" */
.ch-head .ttl{font-size:var(--fs-callout);font-weight:600;letter-spacing:-.01em;line-height:1.25;overflow-wrap:break-word;text-wrap:balance}
.ch-sub{display:block;font-size:var(--fs-footnote);color:var(--label-2);font-variant-numeric:tabular-nums}
.challenges-stats .ch-sub{margin:-4px 0 2px}
.ch-list{display:flex;flex-direction:column;gap:14px;margin-top:14px}
.ch-row{display:flex;align-items:center;gap:12px}
.ch-ic{display:inline-flex;align-items:center;justify-content:center;flex:none;width:32px;height:32px;border-radius:10px;background:var(--surface-2);color:var(--label-2);font-size:var(--fs-body)}
.ch-row.done .ch-ic{background:rgba(48,209,88,0.18);background:color-mix(in srgb,var(--green) 18%,transparent);color:var(--win-ink)}
.ch-body{flex:1;min-width:0}
.ch-t{display:flex;justify-content:space-between;align-items:baseline;gap:10px;font-size:var(--fs-subhead);font-weight:500;letter-spacing:-.01em;line-height:1.3}
.ch-name{min-width:0;text-wrap:pretty}
.ch-n{flex:none;display:inline-flex;align-items:center;gap:3px;font-size:var(--fs-footnote);font-weight:500;color:var(--label-2)}
.ch-row.done .ch-n{color:var(--win-ink)}
.ch-ok{font-size:var(--fs-caption);--icon-stroke:2.6}
.ch-bar{margin-top:7px}
.ch-row.done .pbar i,.ch-mini .done i{background:var(--win-ink)}
.ch-mini{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-top:12px}
.ch-mini .pbar{height:5px}
.ch-note{display:flex;align-items:center;gap:6px;margin-top:14px}
.ch-crown{color:var(--gold-ink)}
.challenges.gold{background:rgba(255,214,10,.08);background:color-mix(in srgb,var(--yellow) 8%,var(--surface))}
.ch-party .streak-party-icon .ch-crown{font-size:1.5rem;--icon-stroke:2}
.ch-shelf-h{margin:20px 0 8px;font-size:var(--fs-footnote);font-weight:600;letter-spacing:-.004em;color:var(--label)}
.ch-shelf{display:grid;grid-template-columns:repeat(auto-fill,minmax(84px,1fr));gap:8px;padding-top:6px}
.ch-month{position:relative;display:flex;flex-direction:column;align-items:center;gap:6px;padding:13px 4px 9px;border-radius:12px;background:var(--surface-2)}
.ch-medals{display:inline-flex;align-items:center;gap:1px;min-height:22px;font-size:1.3125rem}
.ch-slot{width:11px;height:11px;margin:0 4px;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-3)}
.ch-m{font-size:var(--fs-caption);font-weight:600;color:var(--label-2);white-space:nowrap}
.ch-month.gold{background:rgba(255,214,10,0.12);background:color-mix(in srgb,var(--yellow) 12%,var(--surface-2))}
.ch-month.gold .ch-m{color:var(--label)}
.ch-month.gold>.ch-crown{position:absolute;top:-9px;left:50%;transform:translateX(-50%);padding:2px 5px;border-radius:9px;background:var(--surface);font-size:var(--fs-body);box-sizing:content-box;--icon-stroke:2}
.ch-shelf-empty{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;background:var(--surface-2)}
.ch-shelf-empty .ch-medals{font-size:var(--fs-title2);gap:2px}
/* the workout summary: time and volume share the first row, sets get the wider cell of the second
   because "15 sets · 15 work" does not fit a half */
.center .tiles.fin{grid-template-columns:repeat(6,1fr)}
.tiles.fin .tile{grid-column:span 3;min-width:0}
.tiles.fin .tile.wide{grid-column:span 4}
.tiles.fin .tile.narrow{grid-column:span 2}

/* Stats → exercise progress, one row per workout: the date on one line in its own column, the sets
   flush to the end. With both spans free to wrap, "Fri 16 / Oct" broke in two and every set column
   started at a different x (design review 1.4.5, app-screen rule: figures line up). */
.ex-hist{align-items:baseline;gap:12px;padding:6px 0;border-bottom:var(--hair) solid var(--sep)}
.ex-hist-d{flex:none;white-space:nowrap}
.ex-hist-s{min-width:0;text-align:end;text-wrap:pretty}

.ex-best{margin-bottom:6px;line-height:1.4}
.ex-best>.icn{display:inline-block;vertical-align:-2px;margin-inline-end:5px}

/* --- PR badge --- */
.pr{
  display:inline-flex;align-items:center;gap:4px;
  background:rgba(255,214,10,0.18);background:color-mix(in srgb,var(--yellow) 18%,transparent);color:var(--gold-ink);
  border-radius:6px;padding:3px 8px;font-size:var(--fs-caption);font-weight:500;
}
.pr .icn{font-size:var(--fs-footnote)}

/* --- toast --- */
#toast{
  position:fixed;left:50%;transform:translateX(-50%) translateY(6px);
  bottom:calc(96px + var(--sab));z-index:200;
  background:var(--surface-2);background:color-mix(in srgb,var(--surface-2) 88%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(20px);backdrop-filter:saturate(180%) blur(20px);
  /* 22px, not a pill radius: one line (about 41px high) still reads as a pill, and a toast that
     wraps to four lines is a rounded box instead of a circle over the page. */
  border-radius:var(--r-xl);padding:11px 20px;font-size:var(--fs-subhead);font-weight:500;
  box-shadow:0 10px 30px -6px rgba(0,0,0,.5);
  opacity:0;pointer-events:none;transition:opacity var(--med),transform var(--med) var(--ease);
  /* As wide as its text up to 88vw. Without a width, left:50% left it half the screen to wrap
     in, so a long message stood as a narrow column. */
  width:max-content;max-width:88vw;text-align:center;
}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0)}
/* With an action (Undo): the message, then the button at the end, and the toast takes taps. */
#toast.has-action{pointer-events:auto;display:flex;align-items:center;gap:6px;padding:4px 6px 4px 6px;text-align:start}
#toast.has-action .toast-msg{flex:1;min-width:0;padding:7px 0}
#toast .toast-act{flex:none;display:inline-flex;align-items:center;gap:5px;color:var(--acc-ink);font-weight:700;padding:8px 12px;border-radius:14px;min-height:36px}
#toast .toast-act:active{background:var(--label-4);background:color-mix(in srgb,var(--label) 10%,transparent)}
#toast .toast-act .icn{font-size:var(--fs-callout)}
#toast .toast-x{flex:none;display:grid;place-items:center;width:36px;height:36px;border-radius:50%;color:var(--label-2)}
#toast .toast-x:active{background:var(--label-4);background:color-mix(in srgb,var(--label) 10%,transparent)}
#toast .toast-x .icn{font-size:var(--fs-subhead)}
body.no-tabbar #toast{bottom:calc(24px + var(--sab))}
body.no-tabbar.resting #toast{bottom:calc(100px + var(--sab))}

/* --- back to top (components/ScrollTopButton.jsx) --- */
/* Above the tab bar, at the end of the 560px column on a computer, and up over the rest bar while
   it is there. Only transform and opacity move: it pops in with a small overshoot and eases out
   without one. Visibility goes last on the way out, so a hidden button takes no taps or focus.
   The Halloween decorations live at the top of the screen and on the cards, never down here. */
#totop{
  position:fixed;inset-inline-end:max(16px,calc(50vw - 264px));bottom:calc(80px + var(--sab));z-index:45;
  width:44px;height:44px;border-radius:50%;display:grid;place-items:center;
  background:var(--surface-raised);color:var(--acc-ink);border:var(--hair) solid var(--raised-line);
  box-shadow:0 8px 22px -8px rgba(0,0,0,.5);
  opacity:0;transform:translateY(10px) scale(.6);visibility:hidden;pointer-events:none;
  transition:opacity var(--fast),transform var(--med) var(--ease),visibility 0s linear var(--med);
}
#totop.on{
  opacity:1;transform:none;visibility:visible;pointer-events:auto;
  transition:opacity var(--fast),transform 380ms cubic-bezier(.3,1.5,.5,1),visibility 0s;
}
:root[data-theme="light"] #totop{background:var(--surface)}
#totop:active{transform:scale(var(--press-scale-sm))}
#totop:focus-visible{outline:2px solid var(--acc-ink);outline-offset:2px}
#totop .icn{font-size:1.3125rem;--icon-stroke:2.1}
body.resting #totop{bottom:calc(172px + var(--sab))}
/* While it shows, the page ends a button's height further up, so the last row's controls scroll
   out from under it rather than sitting beneath it. */
body.totop-on #app{padding-bottom:calc(144px + var(--sab))}
body.totop-on.resting #app{padding-bottom:calc(232px + var(--sab))}

/* ---------------------------------------------------------------- misc --- */
.empty{text-align:center;color:var(--label-2);padding:44px 20px;font-size:var(--fs-subhead);line-height:1.45}
.empty .ico{font-size:2.125rem;color:var(--label-2);margin-bottom:12px;display:flex;justify-content:center}
/* An empty list with its first action in place (components/EmptyState.jsx, P9): the sentence and
   the button together, centred in a quiet frame where the rows will appear. */
.empty-state{background:var(--surface);border-radius:var(--r-card);padding:28px 20px 22px;margin-block:4px 16px}
.empty-state.in-sect{background:none;margin:0;padding:22px 16px 18px}
.empty-state .ico{font-size:1.875rem;margin-bottom:10px}
.empty-t{font-size:var(--fs-body);font-weight:600;color:var(--label);margin-bottom:4px}
.empty-x{text-wrap:pretty}
.empty-acts{display:flex;flex-direction:column;align-items:center;gap:8px;margin-top:16px}
.empty-acts>.btn{width:auto;min-width:min(240px,100%);padding-inline:20px}
.steps-list{
  padding-inline-start:18px;color:var(--label-2);font-size:var(--fs-subhead);line-height:1.5;
  display:flex;flex-direction:column;gap:9px;
}
.steps-list::marker{color:var(--label-3)}

/* --- month calendar --- */
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:5px;margin-top:10px}
.cal-h{text-align:center;font-size:var(--fs-caption);color:var(--label-2);font-weight:500;padding:2px 0}
.cal-d{
  aspect-ratio:1;border-radius:10px;background:var(--surface);
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;
  font-weight:400;font-size:var(--fs-subhead);color:var(--label);transition:background var(--fast);
}
.cal-d:active{background:var(--press-fill)}
.cal-d.has{background:var(--acc-soft);color:var(--acc-ink)}
.cal-d.today{box-shadow:inset 0 0 0 1.8px var(--acc)}
.cal-d i{width:5px;height:5px;border-radius:50%;background:transparent}
.cal-d i.done{background:var(--acc)}
.cal-d i.plan{background:var(--label-3)}
.cal-d i.ovr{background:var(--orange)}
.cal-d i.noted{background:var(--indigo)}
.cal-d i.recov{background:var(--teal)}
/* A day with a run or a match (lib/activities.js). */
.cal-d i.sport{background:var(--blue)}
/* openNutrition's fasting window on Home (components/SisterApps.jsx FastingLine). */
.fast-line{display:flex;gap:6px;align-items:center;justify-content:center;margin-top:6px;text-align:center}
/* A note pinned at the active gym (lib/journal.js): the gym's map pin, in teal. */
.exnote.gym-pin{color:var(--teal-ink)}
.wk-gym-pin{margin:0 2px 10px}
/* A recovery session's row (components/RecoverySheet.jsx): the teal of its calendar dot. */
.rec-i{background:color-mix(in srgb,var(--teal) 16%,transparent);color:var(--teal-ink)}
@supports not (color: color-mix(in srgb, red 50%, blue)){.rec-i{background:var(--surface-3)}}
/* An activity's row (components/ActivitySheet.jsx): the blue of its calendar dot. */
.act-i{background:color-mix(in srgb,var(--blue) 16%,transparent);color:var(--blue-ink)}
@supports not (color: color-mix(in srgb, red 50%, blue)){.act-i{background:var(--surface-3)}}
/* A planned day gone by without a workout: a hollow ring, not the plan's grey dot (that one is a
   day still to come). A trained day that was moved: the trained dot with an orange ring round it. */
.cal-d i.miss,.cal-legend i.miss{background:transparent;box-shadow:inset 0 0 0 1.3px var(--label-2)}
.cal-d i.moved{outline:1.4px solid var(--orange-ink);outline-offset:1.4px}
.cal-d.sel-day{box-shadow:inset 0 0 0 1.5px var(--label-3)}
.wk-ring.miss{width:.5em;height:.5em;box-shadow:inset 0 0 0 1.5px var(--label-2)}
.wk-note-a{display:block;margin-top:6px;padding:0;border:0;background:none;color:var(--acc-ink);font:inherit;font-weight:500;cursor:pointer;min-height:24px}
.cal-legend{display:flex;gap:14px;justify-content:center;margin-top:12px;font-size:var(--fs-caption);color:var(--label-3)}
.cal-legend i{display:inline-block;width:6px;height:6px;border-radius:50%;margin-inline-end:5px}
/* The streak in the calendar (components/StreakCalendar.jsx): an eighth column with each week's
   mark, a frozen week washed in the freeze's colour, one line on the tapped week. The marks are
   shapes as well as colours (flame, freeze, ring, dashed ring), so they read without colour. */
.cal-grid.with-wk{grid-template-columns:repeat(7,1fr) 26px}
.cal-wk{grid-column:8;align-self:stretch;display:grid;place-items:center;min-height:24px;padding:0;border:0;border-radius:9px;background:none;color:inherit;font-size:var(--fs-subhead);cursor:pointer;touch-action:manipulation;transition:background var(--fast)}
button.cal-wk:active{background:var(--press-fill)}
.cal-wk.sel{background:var(--surface-2);box-shadow:inset 0 0 0 1.5px var(--label-3)}
.cal-d.wk-frozen{background:var(--frost-soft)}
.wk-ring{display:inline-block;width:.62em;height:.62em;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-3)}
.wk-ring.open{box-shadow:none;border:1.5px dashed var(--streak-ink);width:.72em;height:.72em;box-sizing:border-box}
.wk-frz{display:inline-grid;place-items:center;color:var(--frost);--icon-stroke:2}
/* A sick or travel week (1.4.5): the day note's icon, washed like a frozen week but in the plain
   surface tint, so it reads as "carried, not earned" without borrowing the freeze's colour. */
.wk-exc{display:inline-grid;place-items:center;color:var(--label-2);--icon-stroke:2;font-size:.92em}
.cal-d.wk-excused{background:var(--surface-2)}
.streak-excused{display:flex;align-items:flex-start;gap:6px;margin-top:6px}
.streak-excused .wk-exc{flex:none;margin-top:2px}
.wk-legend{flex-wrap:wrap;row-gap:6px;margin-top:8px}
.wk-legend > span{display:inline-flex;align-items:center;gap:5px}
.wk-legend-g{display:inline-grid;place-items:center;flex:none;width:18px;font-size:.875rem}
.wk-note{display:flex;align-items:flex-start;gap:8px;min-height:2.8em;margin-top:12px;padding:10px 12px;border-radius:var(--r);background:var(--surface);line-height:var(--lh-small);text-wrap:pretty}
.wk-note b{font-weight:600}
.wk-note-g{flex:none;display:inline-grid;place-items:center;width:1.2em;margin-top:1px;font-size:var(--fs-subhead)}
/* The streak's freeze rule (components/StreakRule.jsx): three choices as rows, a check on the
   picked one, and the line on what saving means. */
.rule-opts{display:grid;gap:8px}
.rule-opt{display:flex;align-items:flex-start;gap:12px;width:100%;padding:12px 14px;border:0;border-radius:var(--r);background:var(--surface);color:var(--label);font:inherit;text-align:start;cursor:pointer;touch-action:manipulation;transition:background var(--fast),box-shadow var(--fast)}
.rule-opt:active{background:var(--press-fill)}
.rule-opt.on{box-shadow:inset 0 0 0 2px var(--acc)}
.rule-dot{flex:none;display:grid;place-items:center;width:22px;height:22px;margin-top:1px;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-3);font-size:var(--fs-footnote);color:var(--on-acc);--icon-stroke:2.4}
.rule-opt.on .rule-dot{background:var(--acc);box-shadow:none}
.rule-txt{display:grid;gap:2px;min-width:0}
.rule-t{font-weight:600;font-size:var(--fs-callout)}
.rule-d{font-size:var(--fs-footnote);color:var(--label-2);line-height:var(--lh-small);text-wrap:pretty}
.rule-note{display:flex;align-items:flex-start;gap:8px;margin-top:12px;padding:10px 12px;border-radius:var(--r);background:var(--acc-soft);color:var(--label);line-height:var(--lh-small)}
.rule-note .icn{flex:none;margin-top:1px;color:var(--acc-ink)}
.rule-welcome .rule-opt{background:var(--surface-2)}
.rule-welcome-t{font-weight:600;font-size:var(--fs-title3);letter-spacing:var(--ls-title)}
.wk-note-r{color:var(--label-2)}
/* The calendar's head: the streak, what it counts, the freezes, the how-to the first time. */
.streak-sum{margin-bottom:14px}
.streak-sum-top{display:flex;align-items:center;gap:10px}
.streak-sum-flame{display:inline-grid;place-items:center;width:40px;height:40px;border-radius:50%;background:var(--flame-soft);font-size:1.5rem;flex:none}
.streak-sum-n{font-size:var(--fs-title3);font-weight:700;letter-spacing:var(--ls-title);line-height:var(--lh-title);font-variant-numeric:tabular-nums}
.streak-sum-i{flex:none;color:var(--label-2)}
.streak-sum-frz{display:flex;align-items:center;gap:8px;margin-top:10px;padding-inline-start:50px;line-height:var(--lh-small)}
.streak-sum-frz .streak-freezes{font-size:var(--fs-caption);flex:none}
.streak-howto{margin-top:12px;padding:12px 14px 14px;border-radius:var(--r-lg);background:var(--surface);animation:howto-in var(--med) var(--ease) both}
.streak-howto-t{font-weight:600;font-size:var(--fs-subhead);margin-bottom:6px}
.streak-howto ul{list-style:none;margin:0 0 12px;padding:0;display:grid;gap:8px;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.streak-howto li{display:flex;align-items:flex-start;gap:8px}
.streak-howto li .wk-legend-g{margin-top:1px}
@keyframes howto-in{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:none}}
@media (prefers-reduced-motion: reduce){.streak-howto{animation:none}}
/* --- openGym date field + picker (#809, components/DateField.jsx) ---
   The field is a button dressed as the field or row value it replaces; the picker reuses the
   calendar's cells above. Cells are at least 44px tall: at 320px seven columns cannot also be
   44px wide, so the grid gives up gap before it gives up height. */
.datef{display:flex;align-items:center;justify-content:space-between;gap:10px;text-align:start;cursor:pointer;
  min-width:0;max-width:100%;color:var(--label)}
.datef time,.datef .datef-ph{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.datef .datef-ph{color:var(--label-3)}
.datef>.icn{flex:none;color:var(--label-3);font-size:1.125rem}
.field.datef:focus-visible{outline:none;box-shadow:inset 0 0 0 2px var(--acc)}
.timef.datef{display:inline-flex;min-height:32px;margin-inline-start:auto}
.datep-label{text-align:center;margin-bottom:2px}
.datep-head{margin-bottom:2px;gap:6px}
.datep-title{display:inline-flex;align-items:center;gap:4px;min-height:44px;padding:0 8px;border-radius:10px;min-width:0}
.datep-title .datep-t{font-size:var(--fs-title3);font-weight:600;letter-spacing:-.021em;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.datep-title>.icn{flex:none;font-size:.875rem;color:var(--label-3)}
.datep-title:active{background:var(--surface)}
.datep-grid{gap:4px}
.datep-grid .cal-d,.datep-m{aspect-ratio:auto;min-height:44px;font-variant-numeric:tabular-nums}
.datep .cal-d.sel{background:var(--acc);color:var(--on-acc);font-weight:600}
.datep .cal-d:disabled{opacity:.3;cursor:default}
.datep-months{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:10px}
.datep-m{min-height:52px;font-size:var(--fs-callout)}
.datep-today{margin-top:12px;width:100%}

/* --- accent swatches --- */
.swatches{display:flex;gap:12px;flex-wrap:wrap}
.swatch{width:32px;height:32px;border-radius:50%;flex:none;position:relative;transition:transform var(--fast)}
.swatch:active{transform:scale(var(--press-scale-sm))}
/* The ring takes no taps: over the own colour it lay on the colour input, so the picker never opened. */
.swatch.on::after{content:'';position:absolute;inset:-4px;border-radius:50%;box-shadow:0 0 0 2px var(--label);pointer-events:none}
/* The user's own colour (Settings → Accent color): a rainbow ring until there is one, then filled
   with it. The native colour input lies over it, invisible, so the tap lands on the input itself. */
.swatch-own{display:inline-flex;align-items:center;justify-content:center;font-size:var(--fs-subhead);--icon-stroke:2.4}
.swatch-own.unset{
  background:radial-gradient(circle,var(--surface) 0 52%,transparent 54%),
    conic-gradient(#ff453a,#ff9f0a,#ffd60a,#30d158,#40c8e0,#0a84ff,#bf5af2,#ff375f,#ff453a);
  color:var(--label-2);
}
.swatch-input{position:absolute;inset:0;width:100%;height:100%;opacity:0;border:0;padding:0;margin:0;border-radius:50%;cursor:pointer;-webkit-appearance:none;appearance:none}
.swatch-note{margin-top:-4px}
/* Settings → App icon: the previews in the shape of a home-screen icon, the chosen one ringed like a swatch. */
.app-icons{flex-basis:100%;padding-inline-start:41px;display:grid;grid-template-columns:repeat(auto-fill,minmax(52px,1fr));gap:12px}
.app-icon{position:relative;aspect-ratio:1;max-width:60px;border-radius:23%;padding:0;transition:transform var(--fast)}
.app-icon img{width:100%;height:100%;display:block;border-radius:inherit;box-shadow:0 0 0 .5px var(--sep)}
.app-icon:active{transform:scale(var(--press-scale-sm))}
.app-icon:disabled{opacity:1}
.app-icon.on::after{content:'';position:absolute;inset:-4px;border-radius:27%;box-shadow:0 0 0 2px var(--acc);pointer-events:none}
/* Settings → Apple Watch → Rest timer: two watch screens side by side, the chosen one ticked (like Display & Brightness). */
.looks{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,132px),1fr));gap:12px;padding:16px}
.look{display:flex;flex-direction:column;align-items:center;gap:8px;min-height:44px;padding:0;text-align:center}
.look img{width:110px;max-width:100%;height:auto;display:block;border-radius:14px;box-shadow:0 0 0 .5px var(--sep)}
.look-t{font-size:var(--fs-subhead);color:var(--label-2);overflow-wrap:anywhere}
.look.on .look-t{color:var(--label)}
.look-k{width:24px;height:24px;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-2);display:flex;align-items:center;justify-content:center;font-size:14px;--icon-stroke:3}
.look.on .look-k{background:var(--acc);color:var(--on-acc);box-shadow:none}
.look:focus-visible{outline:2px solid var(--acc);outline-offset:2px;border-radius:14px}

/* --- supersets --- */
.ss-label{
  font-size:var(--fs-caption);font-weight:600;letter-spacing:-.004em;text-transform:none;
  color:var(--acc-ink);margin-block:8px 5px;margin-inline-start:4px;display:flex;align-items:center;gap:5px;
}
.ss-label .icn{font-size:var(--fs-footnote)}
/* The routine editor's label opens the superset's name and rest (#292). */
.ss-label-btn{background:none;border:0;padding:4px 6px;margin-inline-start:-2px;border-radius:8px;cursor:pointer;font:inherit;font-size:var(--fs-caption);font-weight:600;min-height:28px;max-width:100%}
.ss-label-btn:active{background:var(--press-fill)}
.ss-label-btn .ss-label-name{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ss-label-btn .dim{font-weight:500;white-space:nowrap}
/* A1, A2…: a member's place in the round (#293). */
.ss-pos{flex:none;min-width:26px;height:22px;padding:0 5px;border-radius:7px;display:inline-flex;align-items:center;justify-content:center;font-size:.7188rem;font-weight:700;color:var(--acc-ink);background:var(--acc-soft, var(--surface-2))}
.item.in-ss{box-shadow:inset 3px 0 0 var(--acc)}
/* A past workout's detail: each exercise opens its history, and a superset's exercises share the
   routine editor's label and bar. */
.wd-ex{margin-bottom:12px;cursor:pointer;border-radius:10px}
.wd-ex>.grow{flex:1;min-width:0}
/* the sets under each exercise name: the second voice. .ss had no rule outside .item, so they came
   out at 17px in full ink, as loud as the name above them (design review 1.4.5). */
/* A saved set, its arrow and its note mark stay on one line. */
.wd-set{white-space:nowrap}
.wd-ex .ss{font-size:var(--fs-subhead);line-height:1.35;color:var(--label-2);margin-top:2px}
.wd-thumb{background:none;border:none;padding:0;cursor:pointer;display:block;flex:none}
.wd-ex:not(.tap-host):active{background:var(--press-fill)}
.wd-ss{box-shadow:inset 3px 0 0 var(--acc);padding-inline-start:11px;margin-bottom:12px}
.wd-ss .ss-label{margin:0 0 8px}
.wd-ss .wd-ex:last-child{margin-bottom:0}
.ss-card{
  border-radius:var(--r-lg);padding:14px;
  background:var(--surface);box-shadow:inset 0 0 0 1.5px var(--acc-line);
}
.workout-swipe-surface{touch-action:pan-y}
.workout-swipe-stack{position:relative;isolation:isolate;overflow:hidden}
.workout-swipe-stack>.workout-swipe-card,.workout-swipe-stack>.workout-swipe-preview{min-width:0}
.workout-swipe-card{position:relative;z-index:2;background:var(--bg)}
.workout-swipe-preview{position:absolute;z-index:1;top:0;inset-inline-start:0;width:100%;pointer-events:none;background:var(--bg)}
/* A superset nests a card inside the page's own gutter, so its inset is paid twice. On a
   narrow phone that left the weight and reps steppers too tight to show a three-digit
   number — reported as "the reps textbox becomes too small when superset on mobile". The
   card only gives up its own padding; the rows inside keep their spacing.
   The give-back runs to 404 px rather than 400, because it may not end before the full insets
   fit: at 401 px they snapped back to 16 + 14 + 14 per side and took 48 px off the row while the
   screen had gained one, so a plain row with an effort column in a superset in the list view —
   285 px of cells in a 281 px card — was 4, 3, 2 and 1 px wider than its card's content box at
   401–404 px and its done tick sat in the card's side padding. 405 px is the width where those
   285 px and the three full insets first add up to the screen, so that is where it ends. */
@media (max-width:404px){
  .ss-card{padding:10px 8px}
  /* The sets card nested in a superset card or a list unit pays a second inset, and in a superset
     in the list view a third; with an L/R row's set number, badge, two steppers, effort and tick
     it is the line that decides whether the numbers fit. 8 px each, and the superset card inside
     a unit keeps 4 (none below 360), so every set row has the same 256 px at 320 as in a plain
     card, and 296–304 at 368. */
  .wl-unit .card,.ss-card .card{padding-inline:8px}
  .wl-unit .ss-card{padding-inline:4px}
}
@media (max-width:359px){
  .wl-unit .ss-card{padding-inline:0}
}
.ss-hd{
  font-size:var(--fs-caption);font-weight:600;color:var(--acc-ink);margin-bottom:12px;
  text-align:center;display:flex;align-items:center;justify-content:center;gap:5px;
}
.ss-ex{position:relative}
.ss-amp{text-align:center;font-size:var(--fs-subhead);font-weight:600;color:var(--acc-ink);margin:14px 0 8px}

/* --- workout list view: every unit stacked, the current one outlined --- */
/* minmax(0, …): a grid's default `auto` track is at least as wide as its widest content, so a set
   row whose cells have floors (see .setrow .stp) would widen the whole unit past the screen and
   push the ticks off it. Capped, a row that does not fit overflows its own card instead. */
.workout-list{display:grid;grid-template-columns:minmax(0,1fr);gap:14px}
.wl-unit{
  border-radius:var(--r-lg);padding:14px 14px 4px;
  background:var(--surface-2);
}
/* scrolled to when the list opens (#224): clear the sticky header above it. Workout.jsx
   measures the header (--whdr-h on .workout-list, safe area included) because it grows when
   the session name wraps; the fallback is the height of a one-line header. */
.wl-unit{scroll-margin-top:calc(var(--whdr-h, var(--sat) + var(--conn) + 80px) + 16px)}
/* A superset is one unit, so finishing a member and moving to the next scrolls to that member's
   own row (Workout.jsx), not the unit: the row needs the same clearance under the sticky header,
   since scroll-margin does not inherit from the .wl-unit around it. Scoped to the list so Cards,
   which has no pinned header, is untouched. */
.workout-list .ss-ex,.workout-list .setrow,.workout-list .setrow-side{scroll-margin-top:calc(var(--whdr-h, var(--sat) + var(--conn) + 80px) + 16px)}
.wl-unit.cur{box-shadow:inset 0 0 0 1.5px var(--acc-line)}
.wl-hd{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px}
.wl-summary{display:grid;gap:8px;padding-bottom:10px}
/* the folded unit is a button (a tap opens it again): full width, text where it always sat */
button.wl-summary{width:100%;padding:0 0 10px;text-align:start;border-radius:var(--r-sm)}

/* --- the chip per exercise at the top of a running workout (#323) --- */
/* One numbered chip per unit, filled from the bottom as far as its work sets are ticked (--f, 0 to 1,
   set by WorkoutChips): orange while it is under way, green once it is full. An orange outline
   says started, so the state reads without the colour. The current one has the accent ring. Every
   chip is the same height whatever its state, and the row scrolls sideways (.chips), so nothing
   here can move the page while you type. 28px chips with the strip's own padding keep the row at
   about the height of the line it replaces. */
.chips.wchips{gap:6px;padding:4px 5px 5px;margin-bottom:11px}   /* room for the current chip's ring: the strip clips; 11 + its 5px padding = 16px under the chips */
.whdr.stick .chips.wchips{margin-bottom:5px}   /* the pinned header's own 6px margin is the rest of the 16 */
.wchip{
  --ring:var(--sep);
  flex:none;position:relative;isolation:isolate;display:inline-flex;align-items:center;justify-content:center;gap:2px;overflow:hidden;   /* own stacking context: WebKit lets the scaling fill ignore the rounded clip otherwise */
  min-width:28px;height:28px;padding:0 8px;border-radius:99px;
  font-size:var(--fs-footnote);font-weight:600;font-variant-numeric:tabular-nums;color:var(--label-2);
  background:var(--surface);
}
/* The fill is a layer scaled from the bottom (transform only), the ring a layer above it. */
.wchip::before,.wchip::after{content:"";position:absolute;inset:0;pointer-events:none}
.wchip::before{background-color:rgba(255,159,10,0.45);background-color:color-mix(in srgb,var(--orange) 45%,var(--surface));transform:scaleY(var(--f,0));transform-origin:bottom;transition:transform 240ms cubic-bezier(0.23,1,0.32,1),background-color 200ms}
.wchip::after{border-radius:inherit;box-shadow:inset 0 0 0 1.5px var(--ring)}
.wchip>*{position:relative;z-index:1}
.wchip .icn{width:12px;height:12px}
.wchip:active{transform:scale(var(--press-scale-sm))}
.wchip.partial{--ring:var(--orange);color:var(--label)}
.wchip.done{--ring:transparent;color:var(--label)}
.wchip.done::before{background-color:var(--green);background-color:color-mix(in srgb,var(--green) 55%,var(--surface))}
.wchip.cur{--ring:transparent;box-shadow:0 0 0 2px var(--bg),0 0 0 3.5px var(--acc);color:var(--label)}
.wchip.partial.cur{--ring:var(--orange)}
@media (prefers-reduced-motion:reduce){.wchip::before{transition:background-color 200ms}}
/* part of the give-back above — one edge for all three insets of a row in the list view */
@media (max-width:404px){
  .wl-unit{padding:10px 8px 2px}
}

/* --- home: today's session row --- */
.today-row{
  display:flex;align-items:center;justify-content:space-between;gap:10px;
  margin-top:12px;padding:12px 14px;border-radius:var(--r);background:var(--surface-2);
  transition:background var(--fast);width:100%;text-align: start;cursor:pointer;
}
.today-row:active{background:var(--surface-3)}
/* The small line over a card's or row's title ("Today", "At the gym", "Recovery", "Running now") in
   sentence case and the readable grey, one rule for all of them: the check-in and recovery cards
   never had one, so "At the gym" / "Check in" rendered as two equal 17px titles. The rest-day line under the title is a subtitle, not a second title. */
.lbl2{font-size:var(--fs-footnote);color:var(--label-2);letter-spacing:var(--ls-small)}
.today-row .ss{font-size:var(--fs-footnote);line-height:1.3;color:var(--label-2);margin-top:2px}
.checkin-card .ttl{font-weight:500;font-size:var(--fs-body);line-height:1.25;letter-spacing:-.012em;margin-top:1px}
.today-row .ttl{
  /* As typed and as translated, never capitalised by CSS: it turned a routine called "Beine und
     Po" into "Beine Und Po (Erledigt)" and "iPhone workout" into "IPhone Workout" (QA 1.4.5). */
  font-weight:500;font-size:var(--fs-body);line-height:1.25;
  letter-spacing:-.012em;margin-top:2px;
  /* two lines before the ellipsis: "Leg Day — in progress" grows past one line in hu/tr/th/pt-BR */
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;text-overflow:ellipsis;
}

/* Below 360px the mini body map and the Start tag leave the name about 120px, so "Push Day"
   already wrapped in ru. The map is a nice-to-have there; the name is what the row is for. */
@media (max-width:359px){
  .today-row .bm-mini-wrap{display:none}
}

/* Only where a pointer really hovers — on a phone :hover sticks to the row after the tap.
   Lighter than :active, which goes all the way to --surface-3, so the two stay distinct. */
@media (hover:hover){
  .today-row:hover{background:var(--surface-3);background:color-mix(in srgb,var(--surface-2),var(--surface-3) 60%)}
  :root[data-theme="light"] .today-row:hover{background:var(--surface-3);background:color-mix(in srgb,var(--surface-2),var(--surface-3) 85%)}
}

/* --------------------------------------------------- desktop (≥1000px) --- */
.cols{display:block}
@media (min-width:1000px){
  #app{max-width:1080px;padding-top:calc(var(--conn) + 32px);padding-bottom:calc(128px + var(--sab))}
  .conn-row{max-width:640px}   /* the width of the .narrow pages below it */
  body.resting #app{padding-bottom:calc(220px + var(--sab))}
  body.no-tabbar #app{padding-bottom:calc(40px + var(--sab))}
  body.no-tabbar.resting #app{padding-bottom:calc(130px + var(--sab))}
  .workout-end-spacer{height:40px}
  .cols{display:grid;grid-template-columns:1fr 1fr;gap:14px;align-items:start}
  .cols>*{min-width:0}
  /* Two columns on the full-width pages (Library, History, Stats, Plan, Muscles). A .narrow page
     is a single 640px column and keeps its lists in one too. The #app in that selector is what
     lets it win: `.narrow .list` alone lost to `#app .list` on specificity, so Home, Workout,
     Admin and the rest showed their lists two-up on a computer. Sheets live in #modal-root,
     outside #app, and are one column at every width. */
  #app .list{display:grid;grid-template-columns:1fr 1fr;gap:8px}
  #modal-root .list,#app .narrow .list{display:flex;flex-direction:column}
  .narrow{max-width:640px;margin:0 auto}
  .tiles{grid-template-columns:repeat(4,1fr)}
  .cols .tiles,.center .tiles{grid-template-columns:1fr 1fr}   /* a 300px dialog has no room for four */
  #tabbar{
    left:50%;right:auto;bottom:16px;transform:translateX(-50%);width:520px;
    border:var(--hair) solid var(--sep-op);border-radius:var(--r-xl);
    padding:7px 10px 9px;box-shadow:0 12px 40px -10px rgba(0,0,0,.5);
  }
  #tabbar button.start{margin-top:-26px}
  .sheet{left:50%;right:auto;margin-left:-320px;width:640px;border-radius:var(--r-xl) var(--r-xl) 0 0}
  .center{width:340px}
  .center.wide{width:440px}
  #timer{left:50%;right:auto;margin-left:-260px;width:520px;bottom:112px}
  /* Back to top: at the end of the wide column, level with the floating tab bar and clear of it,
     so the page's own 128px at the bottom already keeps the last row out from under it. */
  #totop,body.resting #totop{inset-inline-end:max(16px,calc(50vw - 540px + var(--pad)));bottom:calc(20px + var(--sab))}
  body.totop-on #app{padding-bottom:calc(128px + var(--sab))}
  body.totop-on.resting #app{padding-bottom:calc(220px + var(--sab))}
  body.no-tabbar #timer{left:50%;right:auto;bottom:16px;border-radius:var(--r-xl);padding-bottom:10px;box-shadow:0 12px 40px -10px rgba(0,0,0,.5)}
  .exmedia img,.exmedia video{height:380px}
  .hm-wrap{display:flex;flex-direction:column;align-items:center}
}

/* ------------------------------------------------------- gym check-in -- */
/* Mobile-only feature (views/CheckIn.jsx): saved membership codes shown as QR, swiped
   through horizontally. The rail is a scroll-snap track — one card per viewport, no JS
   carousel — with a trailing "+" card to add another. */
.ci-rail{
  display:flex;gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;
  -webkit-overflow-scrolling:touch;scrollbar-width:none;
  padding:4px 0 8px;margin:0 -16px;padding-left:16px;padding-right:16px;
}
.ci-rail::-webkit-scrollbar{display:none}
.ci-card{
  scroll-snap-align:center;flex:0 0 100%;box-sizing:border-box;
  background:var(--surface);border-radius:var(--r-xl);padding:22px 18px;
  display:flex;flex-direction:column;align-items:center;gap:14px;
  transition:transform var(--fast),box-shadow var(--fast),opacity var(--fast);
}
/* header row: edit — title — trash. The two icon buttons are equal fixed widths so the title,
   flexed between them, stays optically centered on the card no matter how long it is. */
.ci-card-hd{display:flex;align-items:center;gap:8px;width:100%}
.ci-card-btn{width:30px;height:30px;font-size:.875rem;flex:none}
.ci-card .ci-label{flex:1;min-width:0;font-size:1.1875rem;font-weight:600;letter-spacing:-.014em;text-align:center;overflow-wrap:anywhere}
.ci-card .ci-value{font-size:.875rem;color:var(--label-2);word-break:break-all;text-align:center;font-variant-numeric:tabular-nums}
/* reorder row under a card (only shown with >1 card): ◀ position ▶ to nudge the card one slot
   along the rail. A plain, reliable control — no drag gesture to fight the horizontal scroll. */
.ci-reorder{display:flex;align-items:center;justify-content:center;gap:14px;margin-top:2px}
.ci-reorder .ci-pos{font-size:var(--fs-footnote);color:var(--label-2);font-variant-numeric:tabular-nums;min-width:44px;text-align:center}
.ci-reorder .iconbtn:disabled{opacity:.3;pointer-events:none}
/* The QR itself: lean-qr paints 1 module per pixel, so scale it up with the browser's
   nearest-neighbour so every module stays a crisp square instead of a blurred blob. White
   quiet-zone padding is baked in by the renderer; the plate underneath just frames it. */
.nexd{display:flex;flex-direction:column;gap:12px;margin:4px 0 10px}
.nexd-note{margin:0 0 14px;line-height:var(--lh-small)}
.ci-qr-plate{background:#fff;border-radius:var(--r-lg);padding:16px}
/* Typing a code by hand, only after a scan or photo found nothing */
.ci-fallback{display:flex;align-items:center;flex-wrap:wrap;gap:4px 10px;margin:-4px 0 16px;padding:10px 12px;border-radius:12px;background:var(--surface-2);font-size:var(--fs-subhead);color:var(--label-2)}
.ci-fallback>span{flex:1 1 180px;min-width:0}
.ci-typedform{display:flex;flex-direction:column;gap:10px;margin:-4px 0 18px;padding:14px;border-radius:var(--r-card);background:var(--surface-2)}
.ci-typed-row{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.ci-typed-row .sect-t{margin:0}
.ci-typed-in{font:600 var(--fs-title3)/1.2 ui-monospace,SFMono-Regular,Menlo,monospace;letter-spacing:.06em;font-variant-numeric:tabular-nums}
.ci-typed-hint{min-height:1.3em;font-size:var(--fs-footnote);color:var(--label-2);line-height:var(--lh-small)}
.ci-typed-hint.bad{color:var(--red)}
.ci-typed-big{align-self:center;max-width:100%;box-sizing:border-box}
.ci-typed-big canvas{max-width:100%;height:auto}
.ci-typed-v{font:600 var(--fs-title2)/1.2 ui-monospace,SFMono-Regular,Menlo,monospace;letter-spacing:.08em;text-align:center;color:var(--label);overflow-wrap:anywhere}
.ci-typed-note{text-align:center}
.ci-typed-act{gap:8px;justify-content:flex-end;flex-wrap:wrap}
.ci-typed{display:flex;align-items:center;flex-wrap:wrap;gap:4px 8px;margin-top:10px;font-size:var(--fs-footnote);color:var(--label-2);text-align:start}
.ci-typed .icn{flex:none;color:var(--orange)}
.ci-typed>span{flex:1 1 160px;min-width:0}
.qr-canvas{display:block;image-rendering:pixelated;image-rendering:crisp-edges;transition:opacity var(--fast)}
/* the trailing add card — a big + on a dashed outline, same footprint as a real card */
.ci-add{
  scroll-snap-align:center;flex:0 0 100%;box-sizing:border-box;
  min-height:280px;border-radius:var(--r-xl);
  border:2px dashed var(--surface-3);background:none;color:var(--label-2);
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;
}
.ci-add:active{transform:scale(var(--press-scale-card))}
.ci-add .icn{font-size:2.5rem;--icon-stroke:1.8}
.ci-add .ci-add-t{font-size:var(--fs-callout);font-weight:500}
/* dots under the rail — which card you're on. Purely a hint; the rail itself is the control. */
.ci-dots{display:flex;justify-content:center;gap:7px;margin-top:4px}
.ci-dot{width:7px;height:7px;border-radius:50%;background:var(--surface-3);transition:background var(--fast),transform var(--fast)}
.ci-dot.on{background:var(--acc);transform:scale(1.15)}
/* browser camera sheet (components/CameraScan.jsx): the video fills a portrait plate, a dashed
   square in the middle says "put the code here" — decoding reads the whole frame regardless. */
.cam-wrap{position:relative;width:100%;aspect-ratio:3/4;max-height:58vh;border-radius:var(--r-lg);overflow:hidden;background:#000}
.cam-wrap video{width:100%;height:100%;object-fit:cover;display:block}
.cam-frame{position:absolute;inset:0;margin:auto;width:62%;aspect-ratio:1;border:2px dashed rgba(255,255,255,.75);border-radius:14px;pointer-events:none}
/* ---------------------------------------------------------------- Plan -- */
/* Schedule | Routines (views/Plan.jsx). A settings-like page, one column at every width. */
.plan-views{margin-bottom:18px}
.plan-views button{min-height:34px;font-size:var(--fs-subhead)}
.plan .plan-mode .lrow-t{white-space:nowrap}
/* The control takes the rest of the row when it fits, and a full line of its own when it does
   not, rather than squeezing "Fixed Week" onto two lines. */
.plan-mode .seg-inline{flex:1 1 200px;min-width:0}
.plan-mode .seg-inline button{white-space:nowrap}
.plan-mode-locked{margin-inline-start:auto;text-align:end}
.plan-sec-h{margin:22px 0 8px;gap:8px;flex-wrap:wrap}
/* Long words (German "Hinzufügen") push the loop's buttons off a 320 px screen; they drop
   to their own line instead and stay on the trailing edge. */
.plan-sec-h>.plan-sec-acts{margin-inline-start:auto}
.plan-sec-h h4.sec{margin:0}
.plan-routines-bar{margin-top:0}
.plan-textbtn{color:var(--acc-ink);font-size:var(--fs-callout);padding:6px 4px;position:relative}
.plan-textbtn::before{content:'';position:absolute;inset:-6px}
.plan .sect-f{margin:0 0 4px}
.plan .list+.sect-f{padding-top:8px}
/* a weekday: short day name, the routine's glyph (a moon on a rest day), what is on it */
.plan-day-n{min-width:30px;flex:none;white-space:nowrap;font-size:var(--fs-subhead);font-weight:600;color:var(--label-2)}
.plan-day-n.today{color:var(--acc-ink)}
/* Arabic names the whole day: one column wide enough for the longest keeps the glyphs aligned */
[dir="rtl"] .plan-day-n{min-width:88px}
.item .lrow-i.rest{background:var(--surface-3);color:var(--label-2)}
/* the loop: a numbered position, lit when up next, a tick once done this round */
.plan-order{
  width:24px;height:24px;border-radius:50%;flex:none;display:grid;place-items:center;
  font-size:var(--fs-footnote);font-weight:600;color:var(--label-2);background:var(--surface-3);--icon-stroke:2.6;
}
.plan-order.next{background:var(--acc);color:var(--on-acc)}
.rotation-row.is-done .tt{color:var(--label-2)}
/* Edit mode, as on an iPhone: a red minus at the start, a handle at the end */
.plan-minus{
  width:24px;height:24px;border-radius:50%;flex:none;display:grid;place-items:center;
  background:var(--red);color:#fff;font-size:.875rem;--icon-stroke:2.6;position:relative;
}
.plan-minus::before{content:'';position:absolute;inset:-10px}
.plan-handle{
  flex:none;align-self:stretch;display:flex;align-items:center;padding:0 6px;margin:-10px -6px -10px 0;
  color:var(--label-3);font-size:1.125rem;cursor:grab;touch-action:none;user-select:none;-webkit-user-select:none;
}
.plan-handle:active{cursor:grabbing;color:var(--label-2)}
.plan [data-reorder-row]{transition:transform var(--fast) var(--ease)}
.plan-link{margin-top:24px}
.plan-empty{padding:28px 20px}
/* Stats: the card Plan links to clears the sticky banners when it is scrolled to */
#weekly-volume{scroll-margin-top:calc(var(--sat) + var(--conn) + 96px)}

/* ------------------------------------------------- duration wheel picker -- */
/* components/DurationWheel.jsx: two scroll-snap wheels under one highlight band. --dw-item is
   WHEEL_ITEM there. The band sits behind the rows; the rows fade and lean back toward the edges
   (painted from JS while scrolling), and the mask softens the top and bottom rows further. */
.dw{--dw-item:40px;position:relative;display:flex;justify-content:center;height:calc(var(--dw-item) * 5);
  margin:4px auto 16px;max-width:320px;user-select:none;-webkit-user-select:none;touch-action:pan-y}
.dw-band{position:absolute;inset-inline:6px;top:calc(var(--dw-item) * 2);height:var(--dw-item);border-radius:10px;
  background:var(--label-4);background:color-mix(in srgb,var(--label) 10%,transparent);pointer-events:none}
.dw-col{position:relative;flex:1;min-width:0;outline:none;border-radius:10px}
.dw-col:focus-visible::after{content:'';position:absolute;inset-inline:8px;top:calc(var(--dw-item) * 2);height:var(--dw-item);
  border-radius:10px;box-shadow:0 0 0 2px var(--acc);pointer-events:none}
.dw-scroll{height:100%;overflow-y:scroll;overflow-x:hidden;scroll-snap-type:y mandatory;overscroll-behavior:contain;
  -webkit-overflow-scrolling:touch;scrollbar-width:none;perspective:420px;
  -webkit-mask-image:linear-gradient(to bottom,transparent 0,#000 34%,#000 66%,transparent 100%);
  mask-image:linear-gradient(to bottom,transparent 0,#000 34%,#000 66%,transparent 100%)}
.dw-scroll::-webkit-scrollbar{display:none}
.dw-pad{height:calc(var(--dw-item) * 2)}
.dw-it{height:var(--dw-item);scroll-snap-align:center;display:flex;align-items:center;justify-content:flex-end;
  padding-inline-end:calc(50% + 2px);font-size:var(--fs-title2);font-variant-numeric:tabular-nums;color:var(--label-2);
  cursor:pointer;transform-origin:50% 50%;will-change:transform,opacity}
.dw-it.on{color:var(--label);font-weight:600}
.dw-it.out{color:var(--label-4)}
.dw-unit{position:absolute;top:calc(var(--dw-item) * 2);height:var(--dw-item);display:flex;align-items:center;
  inset-inline-start:calc(50% + 8px);font-size:var(--fs-body);font-weight:600;color:var(--label);pointer-events:none}
.dw-read{text-align:center;font-size:2.125rem;font-weight:700;letter-spacing:-.02em;font-variant-numeric:tabular-nums;margin:-4px 0 2px}
.dw-foot{text-align:center;margin:-6px 0 14px;line-height:1.4}
@media (hover:hover){.dw-it:hover{color:var(--label)}}

/* ------------------------------------------------------- Settings (v1.3.11) -- */
/* A sub-page's nav bar: the back button names where it goes, the title sits in the middle.
   The back column is at least as wide as its label ("Einstellungen" stays whole), and the two
   side columns share what is left equally, so the title is centred whenever it can be and moves
   over when the label needs the room. Only a label past half the screen is cut. */
.sp-nav{display:grid;grid-template-columns:minmax(max-content,1fr) minmax(0,max-content) minmax(0,1fr);align-items:center;column-gap:6px;
  min-height:44px;margin:4px -6px 10px}
.sp-back{display:inline-flex;align-items:center;gap:2px;color:var(--acc-ink);font-size:var(--fs-body);padding:6px;border-radius:10px;
  min-width:0;max-width:50vw;justify-self:start}
.sp-back span{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sp-back .icn{font-size:var(--fs-title2);--icon-stroke:2.2;flex:none}
/* A long title ("Alertas do temporizador", "Megjelenés és Kezdőlap") takes a second line rather
   than lose its end to an ellipsis next to a whole back label. */
.sp-title{text-align:center;font-weight:600;font-size:var(--fs-body);line-height:1.2;margin:0;overflow:hidden;overflow-wrap:anywhere;-webkit-hyphens:auto;hyphens:auto;
  display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;line-clamp:2;text-wrap:balance}
.sp-root-title{font-size:var(--fs-large);line-height:var(--lh-tight);font-weight:700;letter-spacing:var(--ls-large);margin:2px 0 10px}
.sp-search{margin-bottom:18px}
/* the account card on top of the root: a big round avatar, the name, one line under it */
.lrow.sp-acct{padding-block:12px;gap:14px}
.sp-avatar{width:56px;height:56px;border-radius:50%;flex:none;display:grid;place-items:center;font-size:1.875rem;
  background:linear-gradient(160deg,var(--surface-3),var(--surface-2));color:var(--label-2)}
.sp-acct .lrow-t{font-size:1.1875rem;font-weight:600}
.sp-avatar.on{background:var(--acc-soft);color:var(--acc-ink);font-size:1.5rem;font-weight:700}
/* The profile picture (components/Avatar.jsx): a photo fills the circle, a built-in one sits on
   the accent's tint like the letter does. */
.sp-avatar{overflow:hidden;position:relative}
.sp-avatar.av-photo{background:var(--surface-2)}
.sp-avatar > img{width:100%;height:100%;object-fit:cover;display:block;-webkit-user-drag:none;user-select:none}
.sp-avatar.av-preset{font-size:1.75rem}
.sp-avatar.av-lg{width:96px;height:96px;font-size:2.625rem}
.sp-avatar.av-lg.av-preset{font-size:2.875rem}
.lrow.av-edit{justify-content:center;padding-block:16px 12px}
.av-edit-face{position:relative;border:0;padding:0;background:none;border-radius:50%;cursor:pointer;color:inherit;
  transition:transform var(--fast)}
.av-edit-face:active{transform:scale(var(--press-scale-sm))}
.av-edit-face:focus-visible{outline:2.5px solid var(--acc-ink);outline-offset:3px;border-radius:50%}
.av-edit-badge{position:absolute;right:-2px;bottom:-2px;width:30px;height:30px;border-radius:50%;display:grid;place-items:center;
  background:var(--acc);color:var(--on-acc);font-size:var(--fs-callout);box-shadow:0 0 0 3px var(--surface)}
.av-presets{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:6px 0 14px}
.av-preset{aspect-ratio:1;border-radius:50%;border:0;background:var(--acc-soft);color:var(--acc-ink);font-size:1.875rem;
  display:grid;place-items:center;cursor:pointer;transition:transform var(--fast),box-shadow var(--fast)}
.av-preset:active{transform:scale(var(--press-scale-sm))}
.av-preset.on{box-shadow:0 0 0 2.5px var(--acc)}
.av-preset:focus-visible{outline:2.5px solid var(--acc-ink);outline-offset:3px;border-radius:50%}
/* The crop: the picture under a round window, the corners dimmed. touch-action none: every
   finger here moves or zooms the picture, never the page or the sheet. */
.av-crop-hint{text-align:center;margin:-4px 0 12px}
.av-crop{position:relative;margin:0 auto 14px;border-radius:var(--r-lg);overflow:hidden;background:var(--surface-2);
  touch-action:none;cursor:grab;user-select:none;-webkit-user-select:none}
.av-crop:active{cursor:grabbing}
.av-crop.loading{animation:av-pulse 1.2s ease-in-out infinite alternate}
@keyframes av-pulse{from{opacity:.55}to{opacity:1}}
@media (prefers-reduced-motion:reduce){.av-crop.loading{animation:none}}
.av-crop-img{position:absolute;left:0;top:0;transform-origin:0 0;will-change:transform;pointer-events:none}
.av-crop-ring{position:absolute;inset:0;border-radius:50%;pointer-events:none;
  box-shadow:0 0 0 999px rgba(0,0,0,.52),inset 0 0 0 1.5px rgba(255,255,255,.75)}
.av-zoom{display:flex;align-items:center;gap:10px;margin:0 auto 16px;max-width:264px;color:var(--label-2);font-size:var(--fs-subhead)}
.av-zoom input{flex:1;accent-color:var(--acc)}
.sp-version{text-align:center;margin-top:4px;line-height:1.6}
/* The root rows' previews ("2:00 de descanso · Tarjetas", "Som · Vibração") are two or three facts, and a
   one-line ellipsis cut all but the first. They wrap instead, up to three lines, and never below
   their longest word (min-content, since overflow:hidden would make auto mean 0). On a phone there
   is no room beside the title for both: at 390px "Plan & schedule" broke over two lines because
   "Fixed Week · Mon" kept its width. So on every phone width the preview moves under the title,
   as the row's subtitle, in the secondary grey; a tablet or a desktop keeps it beside the title,
   where there is room (redesign 1.4.5, P10). */
.lrow.sp-root-row .lrow-v{white-space:normal;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:3;line-clamp:3;
  min-width:min-content;max-width:62%;line-height:1.25;text-wrap:balance}
@media (max-width:430px){
  .lrow.sp-root-row:has(.lrow-v){display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;column-gap:12px;row-gap:1px}
  .lrow.sp-root-row:has(.lrow-v) .lrow-i{grid-column:1;grid-row:1 / span 2}
  .lrow.sp-root-row:has(.lrow-v) .lrow-m{grid-column:2;grid-row:1}
  .lrow.sp-root-row .lrow-v{grid-column:2;grid-row:2;min-width:0;max-width:none;text-align:start;font-size:var(--fs-subhead);-webkit-line-clamp:2;line-clamp:2}
  .lrow.sp-root-row:has(.lrow-v) .lrow-c{grid-column:3;grid-row:1 / span 2}
}
.lrow.dis .lrow-i,.lrow.dis .lrow-t,.lrow.dis .sw{opacity:.45}
/* a row a search result jumped to: a short accent wash that fades out */
.lrow.sp-flash,.btn.sp-flash{animation:spflash 1.8s ease}
@keyframes spflash{0%,45%{background:var(--acc-soft)}100%{background:transparent}}
.sp-empty{color:var(--label-2);text-align:center;padding:28px 12px;line-height:1.4}

/* ------------------------------------------------- Integrations (v1.4.4) -- */
/* A card is a settings row: the icon and words are one button (the detail sheet), the action a
   second one at the end, so the row holds no button inside a button. Flat like every settings
   page: no shadow, the section's own surface.
   Integrations pass (REVIEW.md, "## Integrations pass"): text roles instead of px (P1), the row's
   press on --press-fill (P13), pills and the problem line in the status inks with a plain colour
   before every color-mix, the sheets' actions as grouped rows with Disconnect last and red (P4/P6). */
.intg-intro{margin:-2px 4px 14px;padding:0;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
/* Settings → Modules (views/Modules.jsx): the same quiet line on top as Integrations. A module row's
   description may take two lines and wraps rather than ellipsing; the switch stays centred on it. */
.modules-intro{margin:-2px 4px 14px;padding:0;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2);text-wrap:pretty}
.module-row .lrow-s{text-wrap:pretty}
.module-row .sw{flex:none;align-self:center}
.lrow.intg-card{padding:0;gap:0}
.intg-open{display:flex;align-items:center;gap:12px;flex:1;min-width:0;padding:11px 14px;text-align:start;color:inherit;background:none;border-radius:0;
  transition:background-color var(--fast) var(--ease)}
.intg-open:active{background:var(--press-fill)}
.intg-open .lrow-m{min-width:0}
.intg-act{flex:none;margin-inline-end:12px;min-height:32px}
/* A pill sits beside a value (app-screen rule): sentence case, a pale tint, its words in the ink of
   the same hue. The bare system green and orange were 2:1 as text in the light theme. */
.intg-pill{display:inline-flex;align-self:flex-start;margin-top:5px;padding:2px 8px;border-radius:99px;font-size:var(--fs-caption);font-weight:600;
  line-height:1.35;background:var(--surface-2);color:var(--label-2);white-space:nowrap}
.intg-pill.connected{background:rgba(48,209,88,.16);background:color-mix(in srgb,var(--green) 16%,transparent);color:var(--green-ink)}
.intg-pill.attention{background:rgba(255,159,10,.18);background:color-mix(in srgb,var(--orange) 18%,transparent);color:var(--orange-ink)}
.lrow-s .intg-pill{margin-inline-start:6px;margin-top:0;vertical-align:1px}
.intg-chips{display:flex;flex-wrap:wrap;gap:8px;padding:12px 14px}
.btn.intg-chip{background:var(--surface-2);color:var(--label);font-weight:500;min-height:32px}
.btn.intg-chip .icn{font-size:.875rem;color:var(--label-2)}
/* The sheets: one header (glyph, name, the state on the same line), a lead in the secondary grey,
   then the content, then the actions. */
.intg-head{display:flex;align-items:center;flex-wrap:wrap;gap:6px 10px;margin-bottom:10px}
.intg-head .intg-pill{margin-top:0;align-self:center}
.intg-head .intg-h{margin-bottom:0;min-width:0}
.intg-h{display:flex;align-items:center;gap:8px}
.intg-h>span{min-width:0;overflow-wrap:anywhere}
.intg-h .icn{flex:none;color:var(--acc-ink)}
.intg-lead{margin:0 0 14px;font-size:var(--fs-subhead);line-height:1.45;color:var(--label-2);text-wrap:pretty}
.intg-line{font-size:var(--fs-subhead);line-height:1.35}
.intg-url{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:var(--fs-caption);color:var(--label-2);overflow-wrap:anywhere}
.intg-secret{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:var(--fs-subhead);padding:12px 14px;margin-bottom:14px;
  background:var(--surface);border-radius:var(--r-sm);overflow-wrap:anywhere;user-select:all;-webkit-user-select:all}
.intg-btns{display:flex;flex-direction:column;gap:8px}
.intg-note{text-align:center;line-height:1.4;font-size:var(--fs-footnote);color:var(--label-dim);margin:4px 0 0}
/* What a card does: lines to read, a check in the green ink before each, no tile. */
.intg-does{list-style:none;margin:0;padding:6px 16px}
.intg-does li{display:flex;align-items:flex-start;gap:10px;padding-block:8px;font-size:var(--fs-subhead);line-height:1.35}
.intg-does li+li{border-top:var(--hair) solid var(--sep)}
.intg-does .icn{flex:none;font-size:var(--fs-body);margin-top:1px;color:var(--green-ink);--icon-stroke:2.2}
/* The sheets' quiet actions: one grouped list, glyphs in the accent ink (as the routine editor's,
   P4). The destructive one comes last, apart, red. */
.intg-acts{margin-bottom:22px}
.intg-acts .lrow+.lrow::before{inset-inline-start:46px}
.intg-end{margin-top:22px}
.intg-act-i{flex:none;font-size:var(--fs-title3);color:var(--acc-ink)}
.intg-end .intg-act-i{color:var(--red)}
.intg-hook .lrow-m{min-width:0}
/* the URL and the state: side by side when they fit, the pill flush under the URL when not */
.intg-hook .lrow-s{display:flex;flex-wrap:wrap;align-items:center;gap:4px 8px}
.intg-hook .lrow-s .intg-pill{margin:0}
.intg-log .lrow-t{display:flex;align-items:center;gap:8px}
.intg-log-i{flex:none;font-size:var(--fs-body)}
.intg-log .ok .intg-log-i{color:var(--green-ink)}
.intg-log .bad .intg-log-i{color:var(--orange-ink)}
.intg-log .lrow-s{padding-inline-start:25px}
.intg-facts .lrow-t{font-weight:600;font-size:var(--fs-subhead)}
/* The add form: a label you can see over each field, the problem right under the URL. */
.intg-field{display:flex;flex-direction:column;gap:6px;margin-bottom:14px}
.intg-label{font-size:var(--fs-footnote);font-weight:500;color:var(--label-2);padding-inline:4px}
.intg-problem{color:var(--red-ink);font-size:var(--fs-footnote);line-height:var(--lh-small);padding-inline:4px}
.intg-field .field[aria-invalid="true"]{box-shadow:inset 0 0 0 1.5px var(--red-ink)}
@media (max-width:360px){.intg-open{gap:10px;padding-inline:12px}.intg-act{margin-inline-end:10px;padding-inline:8px}}

/* ----------------------------------------------------------- RTL (Arabic) -- */
/* Directional icons flip: back chevrons point right, trailing chevrons point left. */
[dir="rtl"] [data-icon="chevronLeft"],
[dir="rtl"] [data-icon="chevronRight"]{transform:scaleX(-1)}
/* Segmented control: flex order reverses, so the sliding indicator moves the other way. */
[dir="rtl"] .seg-sel{transform:translateX(calc(-100% * var(--i)))}
/* Numbers and dates inside Arabic text still read left-to-right. */
[dir="rtl"] .num,[dir="rtl"] input[type="number"]{direction:ltr}
/* Superset edge stripe points at the inline start (the right, in RTL). */
[dir="rtl"] .item.in-ss,[dir="rtl"] .wd-ss{box-shadow:inset -3px 0 0 var(--acc)}
/* Slider: the thumb is offset from inline-start, which is the right edge in RTL, so the
   half-width centering shift points the other way. */
[dir="rtl"] .sld-knob{transform:translateX(50%)}
[dir="rtl"] .sld.dragging .sld-knob{transform:translateX(50%) scale(1.14)}
/* Switch: the knob rests at inline-start (the right, in RTL), so "on" travels the other
   way — the physical +20px would push it out of the track. */
[dir="rtl"] .sw.on .knob{transform:translateX(-20px)}
[dir="rtl"] .sw.on:active .knob{transform:translateX(-16px)}
/* Chronological grids keep their left-to-right order: heatmap weeks and calendar
   weekdays would otherwise mirror. */
[dir="rtl"] .hm-wrap,[dir="rtl"] .cal-grid{direction:ltr}
/* A line chart is drawn left to right (time runs that way, the y axis sits on the left). Its SVG
   text anchors would flip with the page: the tick labels slid into the plot and the "↑ Harder"
   hint went off the left edge (full QA 146, Persian). */
[dir="rtl"] .chart-i svg{direction:ltr}
/* Tight tracking is tuned for Latin; Arabic is a connected script and gets none. */
[dir="rtl"] *{letter-spacing:0}
.exfix-link{display:inline-flex;align-items:center;gap:5px;margin:14px 0 4px;color:var(--label-3);text-decoration:none}
.list .similar-label{margin:16px 2px 6px;grid-column:1/-1}

/* The edge swipe back (lib/edge-swipe-back.js): the page follows the finger, the one it goes
   back to slides in underneath with a shade over it. The sliding page's own ground reaches the
   screen's edges (--eb-*: how far #app's padding and margins leave it short of them). */
.edge-back-shade{position:fixed;inset:0;background:#000;opacity:.35;pointer-events:none;z-index:1}
.edge-back-page{position:relative;z-index:2;will-change:transform}
.edge-back-page::before{
  content:'';position:absolute;z-index:-1;pointer-events:none;background:var(--bg);
  top:calc(-1 * var(--eb-t,0px));bottom:calc(-1 * var(--eb-b,0px));
  left:calc(-1 * var(--eb-l,0px));right:calc(-1 * var(--eb-r,0px));
  box-shadow:0 0 28px rgba(0,0,0,.28);
}

/* Gym reminder (#614, views/GymReminder.jsx; redrawn again in 1.4.4 to work like Apple Maps).
   Plain grouped rows everywhere; a switched-off gym's row fades but stays readable. */
.gym-row .lrow-s{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.gym-row .lrow-m{min-width:0}
.gym-row.off .lrow-i,.gym-row.off .lrow-m{opacity:.5}
.gym-add-row .lrow-t{color:var(--acc-ink)}
/* The search: the app's own search field (.searchf, as in Settings and the Library). */
.gym-find-bar{margin:0 0 6px}
.gym-find-note{font-size:var(--fs-caption);color:var(--label-2);line-height:1.35;margin:0 4px 14px}
.gym-hit .lrow-m{min-width:0}
.gym-hit .lrow-t{font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.gym-hit .lrow-s{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.gym-hit.busy{opacity:.55}
.gym-hit-none .lrow-t{font-size:var(--fs-subhead);color:var(--label-2)}
/* The editor's map: a rounded card about 40% of the screen, the pin fixed in the middle while the
   map moves under it. The pin lifts a little while you drag. */
.gmap{position:relative;height:clamp(200px,40dvh,380px);border-radius:var(--r-card);overflow:hidden;background:var(--surface-2);isolation:isolate}
.gym-map{position:absolute;inset:0;z-index:0;background:var(--surface-2)}
:root:not([data-theme="light"]) .gym-map .leaflet-tile-pane{filter:invert(1) hue-rotate(180deg) brightness(.92) contrast(.88) saturate(.7)}
.gym-map.leaflet-container{font:inherit}
.gym-map.leaflet-container .leaflet-control-attribution{font-size:.625rem;line-height:1.5;background:var(--surface);color:var(--label-2);opacity:.9;border-radius:8px 0 0 0;padding:1px 7px}
.gym-map.leaflet-container .leaflet-control-attribution a{color:var(--label)}
.gym-radius{stroke:var(--acc);fill:var(--acc);fill-opacity:.14;stroke-width:2}
.gmap-pin{position:absolute;z-index:1000;left:50%;top:50%;width:30px;height:30px;margin:-30px 0 0 -15px;pointer-events:none;transition:transform var(--fast) var(--ease)}
.gmap-pin>span{position:absolute;inset:0;border-radius:50% 50% 50% 0;background:var(--acc);transform:rotate(-45deg);box-shadow:0 3px 8px rgba(0,0,0,.35);border:3px solid #fff}
.gmap-pin>span::after{content:'';position:absolute;inset:7px;border-radius:50%;background:#fff}
.gmap-pin::after{content:'';position:absolute;left:50%;bottom:-3px;width:8px;height:4px;margin-left:-4px;border-radius:50%;background:rgba(0,0,0,.35);transition:transform var(--fast) var(--ease)}
.gmap.moving .gmap-pin{transform:translateY(-8px)}
.gmap.moving .gmap-pin::after{transform:translateY(8px) scale(1.4)}
@media (prefers-reduced-motion:reduce){.gmap-pin,.gmap-pin::after{transition:none}}
.gmap-locate{position:absolute;z-index:1000;top:10px;inset-inline-end:10px;width:40px;height:40px;display:grid;place-items:center;border-radius:10px;background:var(--surface);color:var(--acc-ink);font-size:1.1875rem;box-shadow:0 1px 6px rgba(0,0,0,.25);cursor:pointer}
.gmap-locate:active{background:var(--surface-2)}
.gmap-locate:disabled{opacity:.6}
.gmap-hint{display:flex;flex-direction:column;gap:2px;margin:0 4px 20px}
.gmap-addr{color:var(--label);font-size:var(--fs-subhead)}
/* Rows with their own text input, like iOS's: the label on the start, the text on the end. */
.gym-in-row{cursor:text}
.lrow-in{flex:1 1 60%;min-width:0;background:none;border:0;outline:none;padding:0;font:inherit;font-size:var(--fs-body);letter-spacing:-.012em;color:var(--label);text-align:end}
.lrow-in::placeholder{color:var(--label-3)}
.lrow-in.full{text-align:start}
.gym-radius{padding-block:8px}
.gym-radius .seg{flex:1}
.gym-size{display:flex;flex-direction:column;align-items:center;line-height:1.15}
.gym-size b{font-weight:inherit}
.gym-size small{font-size:var(--fs-caption2);color:var(--label-2);font-variant-numeric:tabular-nums}
.gym-radius .seg button{min-height:42px}
.gym-actions{display:flex;flex-direction:column;gap:10px;margin:0 0 22px}
.gym-remove{justify-content:center}
.gym-remove .lrow-m{flex:none;align-items:center}
.youtube-video{width:100%;min-width:0;margin:8px 0}
.youtube-video iframe{display:block;width:100%;min-height:200px;aspect-ratio:16/9;border:0;border-radius:12px;background:#000}
.youtube-actions{display:flex;justify-content:space-between;gap:8px;margin-top:8px}
.youtube-actions .btn{min-height:44px}

/* Your year in openGym: Home's December card (components/WrappedEntry.jsx). The stories' own
   styles load with them (components/Wrapped.css). */
.wr-home{position:relative;overflow:hidden;background:var(--surface);background:linear-gradient(135deg,color-mix(in srgb,var(--acc) 24%,var(--surface)),var(--surface) 72%)}
.wr-home>.btn{margin-top:12px}
.stp .val .stp-word{font-weight:600;min-width:2.5em;text-align:center;display:inline-block}

/* ------------------------------------------------- 1.4.5 insight cards -- */
/* Weekly sets per muscle (components/WeeklySets.jsx), strength levels (StrengthLevel.jsx) and the
   week/month recap (Recap.jsx). Folded in from insights.css in the 1.4.5 features pass, on the
   shared tokens: text roles, the status inks, rows that divide with the list's hairline rule
   (between rows only, never above the first), 44px rows for what is tapped. */

/* Stats redesign: the one bar system (components/StatBars.jsx). Every list of amounts on Stats is a
   .sbar-row: the name, a track with the fill, an optional target band and an optional plan tick,
   and the value with tabular figures at the end. Fill colours by tone: grey for what supports the
   screen and for room left under a range, the green ink in range, the orange ink past it (the
   1.4.5 features pass's inks, 4.5:1 in both themes); never a colour without the figure beside it.
   Rows divide with the list's hairline, between rows only. */
.sbar-list{display:flex;flex-direction:column}
.sbar-row{display:grid;grid-template-columns:minmax(0,1fr) 30% minmax(6.5em,max-content);align-items:center;column-gap:10px;min-height:36px;padding:5px 0}
.sbar-row+.sbar-row{border-top:var(--hair) solid var(--sep)}
.sbar-row.tap{min-height:44px;margin-inline:-6px;padding-inline:6px;border-radius:8px;cursor:pointer;transition:background-color var(--fast) var(--ease)}
.sbar-row.tap:active{background:var(--press-fill)}
.sbar-n{min-width:0;font-size:var(--fs-subhead);line-height:var(--lh-small);overflow-wrap:break-word}
.sbar-row.on .sbar-n{font-weight:600}
.sbar-t{position:relative;height:8px;border-radius:4px;background:var(--surface-2)}
.sbar-f{position:absolute;inset-block:0;inset-inline-start:0;border-radius:4px;background:var(--label-2)}
.sbar-band{position:absolute;inset-block:0;background:rgba(48,209,88,.22);background:color-mix(in srgb,var(--green-ink) 22%,transparent)}
:root[data-theme="light"] .sbar-band{background:rgba(26,127,55,.18);background:color-mix(in srgb,var(--green-ink) 18%,transparent)}
.sbar-row:has(.sbar-band) .sbar-f{inset-block:2px;border-radius:3px}
.sbar-tick{position:absolute;inset-block:-3px;width:2px;border-radius:1px;background:var(--label)}
.sbar-row.acc .sbar-f{background:var(--acc)}
.sbar-row.in .sbar-f{background:var(--green-ink)}
.sbar-row.above .sbar-f{background:var(--orange-ink)}
.sbar-v{font-size:var(--fs-subhead);line-height:var(--lh-small);font-variant-numeric:tabular-nums;text-align:end;white-space:nowrap;color:var(--label)}
.sbar-v b{font-weight:600}
.sbar-of{color:var(--label-2)}
/* a two-line row: the name with a small tag, then a footnote line (Strength's exercises) */
.sbar-2l .sbar-n{display:flex;flex-direction:column;gap:1px}
.sbar-l1{display:flex;align-items:baseline;gap:6px;min-width:0}
.sbar-l1>span:first-child{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.sbar-tag{flex:none;font-size:var(--fs-caption2);color:var(--label-dim)}
.sbar-l2{display:block;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2);font-weight:400;white-space:normal}
.sbar-find{display:flex;justify-content:flex-end;margin-top:6px}
.sbar-list+.btn,.sbar-find+.btn,.slevel-row+.btn{margin-top:6px}
/* A phone narrower than about 400px has no room for name, bar and figure on one line: the name and
   the figure share the first line and the bar runs the full width under them, so no name is ever
   broken inside a word ("Should / ers") and every bar still starts on the same edge. */
@media (max-width:400px){
  .sbar-row{grid-template-columns:minmax(0,1fr) auto;grid-template-areas:"n v" "t t";row-gap:5px;padding:7px 0}
  .sbar-n{grid-area:n}
  .sbar-v{grid-area:v}
  .sbar-t{grid-area:t}
}
/* One legend style: the swatch is the mark it explains, scaled down. */
.slegend{display:flex;flex-wrap:wrap;align-items:center;gap:4px 14px;margin:8px 0 0;padding:0;list-style:none;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.slegend li{display:inline-flex;align-items:center;gap:6px;min-width:0}
.slegend li.muted{color:var(--label-dim)}
.slegend-m{flex:none;width:10px;height:10px;border-radius:3px;background:var(--m,var(--label-2))}
.slegend-m.band{width:14px;height:8px;border-radius:2px;background:rgba(48,209,88,.22);background:color-mix(in srgb,var(--green-ink) 22%,transparent)}
:root[data-theme="light"] .slegend-m.band{background:rgba(26,127,55,.18);background:color-mix(in srgb,var(--green-ink) 18%,transparent)}
.slegend-m.tick{width:2px;height:12px;border-radius:1px;background:var(--label)}
.slegend-m.dot{width:8px;height:8px;border-radius:50%}
.slegend-v{color:var(--label);font-variant-numeric:tabular-nums;white-space:nowrap}
/* a share of a whole: one bar, 2px seams, its legend as a two-column key with the figures */
.sstack-bar{display:flex;gap:2px;height:14px;border-radius:4px;overflow:hidden;background:var(--surface-2)}
.sstack-bar>span{min-width:2px}
.sstack-legend{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:6px 16px;margin-top:10px}
.sstack-legend .slegend-v{margin-inline-start:auto}

/* The Muscles card: one line of controls, the week or the period's note, the map, the bars, the key. */
.mus-ctl{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:8px}
.mus-ctl>.seg{flex:1 1 150px;margin:0;min-width:0}
.mus-ctl>.seg button span{white-space:nowrap}
.mus-ctl>.menu-btn{flex:none;margin-inline-start:auto}
.mus-week{display:flex;align-items:center;justify-content:space-between;gap:8px;margin:0 0 4px}
.mus-week .small{font-weight:600}
.mus-cap{margin:2px 0 8px;min-height:28px}
.mus-hard.on{color:var(--gold-ink)}
.mus-key{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:4px 8px;margin-top:8px}
.mus-key .slegend{margin:0}
.mus-miss{display:flex;align-items:center;gap:8px;width:100%;min-height:44px;margin-top:8px;padding:0;border:0;border-top:var(--hair) solid var(--sep);background:none;color:var(--label-2);font:inherit;font-size:var(--fs-footnote);text-align:start;cursor:pointer;transition:background-color var(--fast) var(--ease)}
.mus-miss:active{background:var(--press-fill)}
.mus-miss>span:first-child{flex:1;min-width:0}
.mus-miss-n{color:var(--label);font-variant-numeric:tabular-nums}
.mus-miss .chev{flex:none}
.mus-miss+.mchips{margin:2px 0 4px}
/* the map a size smaller here than on its own: the bars under it carry the figures */
.muscles-card .bm-v{max-height:min(30vh,200px)}

/* the Home line under the streak: a row in the card, 44px, filling on a press */
.wsets-home{display:flex;align-items:center;gap:8px;width:100%;min-height:44px;margin-top:8px;padding:6px 0;border:0;border-top:var(--hair) solid var(--sep);
  background:none;color:var(--label-2);font:inherit;font-size:var(--fs-footnote);line-height:var(--lh-small);text-align:start;cursor:pointer;transition:background var(--fast)}
.wsets-home:active{background:var(--press-fill)}
/* Motivation off (Settings → Modules): the line is a card of its own, no streak above to divide from. */
.wsets-solo{padding-block:6px}
.wsets-solo .wsets-home{margin-top:0;border-top:0}
.wsets-home .icn:first-child{color:var(--green-ink);flex:none}
.wsets-home span{flex:1;min-width:0}
/* the ranges sheet: the name, then low and high; the steppers go under the name when the two
   do not fit beside it (a 320px phone, a long name, a large text size) */
.wsets-edit{display:flex;align-items:center;flex-wrap:wrap;gap:6px 8px;padding:8px 0}
.wsets-edit+.wsets-edit{border-top:var(--hair) solid var(--sep)}
.wsets-edit-n{flex:1 1 5.5em;min-width:0;font-weight:500;overflow-wrap:break-word}
.wsets-edit-r{flex:none;display:flex;align-items:center;gap:6px;margin-inline-start:auto}
.wsets-edit-r .stp{flex:none;width:108px}

/* Strength level: five steps, the reached ones in the accent's ink (a bar that carries meaning
   keeps 3:1, as the streak's do). */
.slevel-name{font-size:var(--fs-title3);font-weight:600;line-height:var(--lh-title);letter-spacing:var(--ls-title)}
.slevel-bar{display:grid;grid-template-columns:repeat(5,1fr);gap:3px;margin:6px 0}
.slevel-bar span{height:6px;border-radius:3px;background:var(--surface-2)}
.slevel-bar span.on{background:var(--acc-ink)}
/* the Stats card: one line a lift (stats redesign): the lift, then its level and ratio at the end
   of the line; on a narrow phone or a long name the level wraps under it, never cut. */
.slevel-row{display:flex;align-items:baseline;flex-wrap:wrap;gap:2px 12px;padding:9px 0}
.slevel-row+.slevel-row{border-top:var(--hair) solid var(--sep)}
.slevel-ex{flex:1 1 9em;font-size:var(--fs-subhead);font-weight:500;min-width:0;overflow-wrap:break-word}
.slevel-meta{flex:none;margin-inline-start:auto;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2);font-variant-numeric:tabular-nums}
.slevel-meta b{color:var(--label);font-weight:600}
.slevel-src{margin-top:8px}
.slevel-about{padding:0;border:0;background:none;color:var(--acc-ink);font:inherit;cursor:pointer;text-decoration:underline;text-underline-offset:2px}
/* About you: a field's label over it, the "not set" hint on one line with its icon */
.about-lbl{margin:0 0 6px;font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.about-hint{display:flex;align-items:center;gap:5px;margin-top:6px}
.about-hint .icn{flex:none}
.stp.unset .num{color:var(--label-3)}

/* Your week / Your month: four tiles in the sheet. The figure is a display size in a fixed box. */
.recap-tiles{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:12px 0}
.recap-tile{padding:12px;border-radius:var(--r-card);background:var(--surface-2);min-width:0}
.recap-v{font-size:1.5rem;font-weight:700;letter-spacing:-.02em;line-height:1.2;font-variant-numeric:tabular-nums;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.recap-most{display:flex;align-items:center;gap:6px;margin:4px 0 16px}
.recap-most .icn{flex:none}

/* Home's week countdown under the strip (#753) */
.wkleft{margin:6px 0 2px;text-align:center}
.wkleft.done{color:var(--green-ink)}

/* ------------------------------------------------------ stats redesign -- */
/* The headline numbers as one divided card (app screens: KPIs are type, not tiles): three across,
   the lifetime total under them at full width. */
.kpis{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:12px;background:var(--surface);border-radius:var(--r-card)}
/* Two across when the Body module is off (Settings → Modules): no Weight 30d, no empty third. */
.kpis.two{grid-template-columns:repeat(2,minmax(0,1fr))}
.kpis .tile{background:none;border-radius:0;padding:12px 14px;min-width:0;position:relative}
.kpis .tile+.tile{border-inline-start:var(--hair) solid var(--sep)}
.kpis .tile.wide{grid-column:1 / -1;border-inline-start:0;border-top:var(--hair) solid var(--sep)}
.kpis .tile .l{font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2);overflow-wrap:break-word}
.kpis .tile .v{font-size:var(--fs-title2);margin-top:2px;overflow-wrap:anywhere}
/* A card folded to one line (Challenges on Stats): the whole line is the button, 44px or more. */
.card-fold{display:flex;align-items:center;gap:10px;width:100%;min-height:44px;margin:-4px 0;padding:0;border:0;background:none;color:inherit;font:inherit;text-align:start;cursor:pointer}
.card-fold-t{flex:1;display:flex;flex-direction:column;gap:2px;min-width:0}
.card-fold-k{font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.card-fold-s{font-size:var(--fs-body);font-weight:600;line-height:1.25;overflow-wrap:break-word}
.card-fold .chev{flex:none;color:var(--label-2)}
.card-fold-b{margin-top:14px}
/* Exercise progress: what to chart as one inset group, the caption, a day a row. */
.card .ex-pick{background:var(--surface-2);margin-bottom:10px}
.ex-pick .lrow-stack-value .lrow-v{white-space:normal;overflow-wrap:break-word}
.ex-cap{margin-top:8px;line-height:var(--lh-small)}
.ex-cap b{font-weight:600}
.ex-note{margin-top:4px;line-height:var(--lh-small)}
.ex-legend{margin-top:6px}
.ex-days{margin-top:10px}
.ex-day{display:grid;grid-template-columns:auto minmax(0,1fr) 4.2em;align-items:center;gap:10px;min-height:44px;margin-inline:-6px;padding:4px 6px;border-radius:8px;cursor:pointer;transition:background-color var(--fast) var(--ease)}
.ex-day+.ex-day{border-top:var(--hair) solid var(--sep)}
.ex-day:active{background:var(--press-fill)}
.ex-day-d{font-size:var(--fs-footnote);color:var(--label-2);white-space:nowrap}
.ex-day-s{font-size:var(--fs-subhead);text-align:end;font-variant-numeric:tabular-nums;overflow-wrap:anywhere}
.ex-day-e{text-align:end}
/* effort on a day: a dot as full as the chart's (fuller = less left in the tank) and its number */
.ex-eff{display:inline-flex;align-items:center;gap:4px;font-size:var(--fs-caption);color:var(--label-2);white-space:nowrap}
.ex-eff::before{content:"";flex:none;width:7px;height:7px;border-radius:50%;background:var(--gold-ink);opacity:calc(.3 + var(--m, 1) * .7)}
/* Effort: the average leads, the share of hard sets is its sentence */
.effort-head{display:flex;align-items:baseline;flex-wrap:wrap;gap:4px 8px}
.effort-sub{margin-top:4px;line-height:var(--lh-small)}
.effort-sub b{font-weight:600}
.effort-off{margin-top:4px;color:var(--gold-ink)}
.effort-foot{margin-top:12px;line-height:var(--lh-small)}
.card h2 .dim{text-transform:none;letter-spacing:0}
.stats-list-h{margin-bottom:10px}
.stats-links{margin-bottom:12px}
.effort-card h4.sec{margin:16px 0 6px;padding:0}
/* A phone under 360px: three cells of about 90px; the figure a step smaller so "-1.6 kg" stays on
   one line (it broke as "-1.6 / kg" at 320). */
@media (max-width:360px){
  .kpis .tile{padding:10px 11px}
  .kpis .tile .v{font-size:var(--fs-title3)}
}

/* Settings → Sound, a sound of one's own (components/OwnSounds.jsx): the row is two buttons, the
   pick (everything but the bin) and the bin. */
.own-snd{padding-block:6px}
.own-snd-pick{display:flex;align-items:center;gap:12px;flex:1;min-width:0;min-height:34px;padding:0;border:0;background:none;color:inherit;font:inherit;text-align:start;cursor:pointer}
.own-snd-pick:active{opacity:.7}
.own-snd-pick:focus-visible{outline:2px solid var(--acc);outline-offset:2px;border-radius:8px}

/* ---------------------------------------------------------- trainer -- */
/* The trainer dashboard (views/Trainer.jsx, components/TrainerMember.jsx) and the member's inbox
   in Trainer & gym. One idea carries it: each person is a row you can read without opening it,
   with this week as dots on the right (filled done, ring still planned). Everything else stays
   quiet on the app's own grouped surfaces. On a wide screen the list and the person sit side by side. */
@media (min-width:1000px){#app:has(.tr-dash.wide){max-width:1180px}}
.tr-dash.wide{display:grid;grid-template-columns:minmax(340px,400px) 1fr;gap:28px;align-items:start}
.tr-dash.wide .tr-col-r{position:sticky;top:calc(var(--sat) + 12px);max-height:calc(100dvh - var(--sat) - 24px);overflow:auto;padding-bottom:24px;scrollbar-width:thin}
.tr-switch{margin:4px 0 14px}
.tr-pad{padding:12px 4px}
.tr-controls{display:flex;gap:10px;align-items:center;margin:10px 0 14px}
.tr-controls .tr-filter{flex:1;min-width:0}
.tr-rows{display:flex;flex-direction:column;background:var(--surface);border-radius:var(--r-card);overflow:hidden}
.tr-rows:empty{display:none}
.tr-row{display:flex;align-items:center;gap:6px;padding-inline-start:10px;position:relative}
.tr-row+.tr-row::before{content:'';position:absolute;top:0;inset-inline:62px 0;border-top:var(--hair) solid var(--sep)}
.tr-row>.chk{flex:none}
.tr-row-b{flex:1;min-width:0;display:flex;align-items:center;gap:12px;padding:12px 14px 12px 4px;background:none;border:0;color:inherit;font:inherit;text-align:start;cursor:pointer;
  -webkit-user-select:none;user-select:none;-webkit-touch-callout:none;transition:background var(--fast) var(--ease);border-radius:10px}
.tr-row-b:active{background:var(--press-fill)}
.tr-row-b:disabled{cursor:default;opacity:.62}
.tr-row-b:disabled:active{background:none}
.tr-row.cur .tr-row-b{background:var(--acc-soft)}
.tr-row.paused .tr-av{filter:grayscale(1);opacity:.6}
.tr-row-m{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
.tr-row-t{font-size:var(--fs-body);font-weight:600;letter-spacing:var(--ls-body);line-height:var(--lh-title);display:flex;gap:8px;align-items:baseline;min-width:0;overflow-wrap:anywhere}
.tr-row-g{font-size:var(--fs-caption);font-weight:500;color:var(--label-2);white-space:nowrap}
.tr-row-s{font-size:var(--fs-footnote);line-height:var(--lh-small);color:var(--label-2)}
.tr-row-c{flex:none;color:var(--label-3);font-size:var(--fs-footnote)}
.tr-av{flex:none;display:inline-grid;place-items:center;width:40px;height:40px;border-radius:50%;font-weight:650;letter-spacing:.01em;
  color:var(--tint);background:var(--surface-2);background:color-mix(in srgb,var(--tint) 18%,transparent)}
.tr-dots{flex:none;display:inline-flex;gap:4px;align-items:center}
.tr-dots i{width:8px;height:8px;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-3)}
.tr-dots i.on{background:var(--acc);box-shadow:none}
.tr-flags{display:flex;flex-wrap:wrap;gap:5px;margin-top:4px}
.tr-flags-wide{margin:-4px 0 14px}
.tr-pill{display:inline-flex;align-items:center;gap:4px;padding:2px 8px 2px 6px;border-radius:99px;font-size:var(--fs-caption);font-weight:500;line-height:1.5;
  color:var(--pill);background:var(--surface-2);background:color-mix(in srgb,var(--pill) 14%,transparent)}
.tr-pill .icn{font-size:var(--fs-caption2)}
.tr-pill.good{--pill:var(--green)}
.tr-pill.warn{--pill:var(--orange)}
.tr-pill.info{--pill:var(--blue)}
.tr-bulk{position:sticky;bottom:calc(96px + var(--sab));z-index:5;display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:14px;padding:10px 10px 10px 16px;
  border-radius:var(--r-lg);background:var(--bg-el);background:color-mix(in srgb,var(--bg-el) 82%,transparent);backdrop-filter:blur(20px) saturate(170%);-webkit-backdrop-filter:blur(20px) saturate(170%);
  box-shadow:0 8px 30px rgba(0,0,0,.28),inset 0 0 0 var(--hair) var(--raised-line);font-weight:600}
.tr-hello{display:flex;flex-direction:column;align-items:center;text-align:center;gap:12px;padding:28px 18px 32px;background:var(--surface);border-radius:var(--r-card)}
.tr-hello>.icn{font-size:2.125rem;color:var(--acc-ink)}
.tr-hello p{color:var(--label-2);max-width:32ch;text-wrap:balance;line-height:var(--lh-small)}
.tr-hello .btn{width:auto}
.tr-empty{color:var(--label-2);font-size:var(--fs-subhead);padding:14px 4px;line-height:var(--lh-small)}
.tr-req{gap:10px}
.tr-req .btn{flex:none}
.tr-add{display:flex;gap:8px;padding:10px 12px}
.tr-add .field,.tr-add input{flex:1;min-width:0}
.tr-chips{display:flex;gap:6px;flex-wrap:wrap;margin:10px 0 12px}
.tr-placeholder{display:grid;place-items:center;gap:10px;text-align:center;padding:90px 30px;color:var(--label-3)}
.tr-placeholder .icn{font-size:2.75rem}
.tr-placeholder p{max-width:34ch;color:var(--label-2);text-wrap:balance}

/* one member */
.tr-detail{padding-bottom:12px}
.tr-dh{display:flex;align-items:center;gap:14px;margin:8px 0 16px}
.tr-dh h2{font-size:var(--fs-title2);font-weight:700;letter-spacing:var(--ls-title);line-height:var(--lh-title);overflow-wrap:anywhere}
.tr-dh .sub{color:var(--label-2);font-size:var(--fs-subhead);margin-top:2px}
.tr-dh-t{min-width:0}
.tr-back{flex:none;margin-inline-end:-4px}
.tr-tabs{margin-bottom:16px}
.tr-pane{display:flex;flex-direction:column;gap:12px}
.tr-pane>.btn{margin-top:2px}
.tr-tiles{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
@media (min-width:640px){.tr-tiles{grid-template-columns:repeat(4,minmax(0,1fr))}}
.tr-tile{background:var(--surface);border-radius:var(--r-card);padding:12px 14px;min-width:0}
.tr-tile-l{font-size:var(--fs-footnote);color:var(--label-2)}
.tr-tile-v{font-size:var(--fs-title3);font-weight:650;letter-spacing:var(--ls-title);margin-top:2px;font-variant-numeric:tabular-nums;overflow-wrap:anywhere}
.tr-tile-s{font-size:var(--fs-caption);color:var(--label-2);line-height:var(--lh-small)}
.tr-card{background:var(--surface);border-radius:var(--r-card);padding:14px}
.tr-card-t{font-size:var(--fs-subhead);font-weight:600;margin-bottom:10px;letter-spacing:var(--ls-small)}
.tr-line{display:flex;flex-wrap:wrap;align-items:baseline;justify-content:space-between;gap:2px 12px;padding:8px 0;position:relative}
.tr-line+.tr-line{border-top:var(--hair) solid var(--sep)}
.tr-line-t{flex:1 1 55%;min-width:0;font-size:var(--fs-callout);display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.tr-line-v{font-size:var(--fs-subhead);font-variant-numeric:tabular-nums;text-align:end}
.tr-line-v b.up{color:var(--green);font-weight:600}
.tr-line-v b.down{color:var(--red);font-weight:600}
.tr-line-i{color:var(--label-2);font-size:var(--fs-footnote)}
.tr-pr{color:var(--yellow);font-size:var(--fs-footnote)}
.tr-note{flex-basis:100%;font-size:var(--fs-footnote);color:var(--label-2);font-style:italic}
.tr-badge{font-size:var(--fs-caption2);font-weight:600;padding:1px 7px;border-radius:99px;color:var(--acc-ink);background:var(--acc-soft)}
.tr-by{font-size:var(--fs-caption);color:var(--label-2);margin-top:6px}
.tr-x{flex:none;display:grid;place-items:center;width:28px;height:28px;border-radius:50%;border:0;background:var(--surface-2);color:var(--label-2);cursor:pointer;font-size:var(--fs-caption2)}
.tr-x:active{transform:scale(var(--press-scale-sm))}
.tr-bars{display:grid;grid-auto-flow:column;grid-auto-columns:1fr;gap:6px;height:118px;align-items:end}
.tr-bar{display:grid;grid-template-rows:16px 1fr 16px;height:100%;text-align:center;min-width:0}
.tr-bar-n{font-size:var(--fs-caption2);color:var(--label-2);font-variant-numeric:tabular-nums;align-self:end}
.tr-bar-f{align-self:end;width:100%;border-radius:5px 5px 2px 2px;background:var(--acc-2);background:color-mix(in srgb,var(--acc) 42%,var(--surface-3))}
.tr-bar.now .tr-bar-f{background:var(--acc)}
.tr-bar-l{font-size:var(--fs-caption2);color:var(--label-3);white-space:nowrap;overflow:hidden;align-self:end}
.tr-weight{display:flex;align-items:flex-end;gap:16px;justify-content:space-between}
.tr-weight-v{font-size:var(--fs-title2);font-weight:650;font-variant-numeric:tabular-nums}
.tr-spark{display:block;width:100%;max-width:220px;height:40px;fill:none;stroke:var(--teal);stroke-width:2;stroke-linejoin:round;stroke-linecap:round}
.tr-card .tr-spark{margin:2px 0 6px}
.tr-weight .tr-spark{width:52%;margin:0}
.tr-wo{padding:0}
.tr-wo-h{display:grid;grid-template-columns:1fr auto;grid-template-areas:'d c' 'n c' 'm c' 'p c';align-items:center;width:100%;padding:12px 14px;background:none;border:0;color:inherit;font:inherit;text-align:start;cursor:pointer;row-gap:1px}
.tr-wo-h>.tr-pill{grid-area:p;justify-self:start;margin-top:5px}
.tr-wo-d{grid-area:d;font-size:var(--fs-caption);color:var(--label-2)}
.tr-wo-n{grid-area:n;font-size:var(--fs-body);font-weight:600;letter-spacing:var(--ls-body)}
.tr-wo-m{grid-area:m;font-size:var(--fs-footnote);color:var(--label-2);font-variant-numeric:tabular-nums}
.tr-wo-c{grid-area:c;color:var(--label-3);font-size:var(--fs-footnote)}
.tr-wo-b{padding:0 14px 6px}
.tr-wo-a{padding:4px 14px 14px;display:flex;gap:8px}
.tr-card>.tr-wo-a{padding-inline:0;padding-bottom:0}
.tr-comment{display:flex;gap:8px;align-items:flex-start;margin:0 14px 10px;padding:9px 12px;border-radius:12px;background:var(--acc-soft);font-size:var(--fs-subhead);line-height:var(--lh-small)}
.tr-comment .icn{flex:none;color:var(--acc-ink);margin-top:2px}
.tr-comment span:nth-child(2){flex:1;min-width:0;overflow-wrap:anywhere}
.tr-week-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:4px}
@media (max-width:520px){.tr-week-grid{grid-template-columns:1fr}.tr-day{display:flex;gap:12px;align-items:baseline}}
.tr-day{padding:8px 6px;border-radius:10px;background:var(--surface-2);min-width:0}
.tr-day.on{background:var(--acc-soft)}
.tr-day-n{display:block;font-size:var(--fs-caption);font-weight:600;color:var(--label-2);min-width:34px}
.tr-day-r{display:block;font-size:var(--fs-footnote);overflow-wrap:anywhere}
.tr-day:not(.on) .tr-day-r{color:var(--label-3)}
.tr-foot{color:var(--label-2);font-size:var(--fs-footnote);margin:16px 4px 0;line-height:var(--lh-small)}
.tr-foot-a{margin-top:16px}
.tr-ph-n{color:var(--label-2);font-weight:500;font-variant-numeric:tabular-nums}
.tr-ph-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:6px}
@media (min-width:640px){.tr-ph-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
.tr-ph{position:relative;aspect-ratio:3/4;border:0;padding:0;border-radius:10px;overflow:hidden;background:var(--surface-2);color:var(--label-3);display:grid;place-items:center;cursor:pointer;transition:transform 160ms var(--ease)}
.tr-ph:active:not(:disabled){transform:scale(var(--press-scale-card))}
.tr-ph:disabled{cursor:default}
.tr-ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity 200ms ease}
.tr-ph.in img{opacity:1}
.tr-ph-d{position:absolute;inset-inline:0;bottom:0;padding:14px 6px 4px;font-size:var(--fs-caption2);color:#fff;text-align:start;background:linear-gradient(transparent,rgba(0,0,0,.55));font-variant-numeric:tabular-nums}
.tr-ph:not(.in) .tr-ph-d{background:none;color:var(--label-3)}
.tr-ph-big{margin:0 0 10px;border-radius:12px;overflow:hidden;background:var(--surface-2)}
.tr-ph-big img{display:block;width:100%;max-height:70vh;object-fit:contain;background:#000}
.tr-ph-wait{aspect-ratio:3/4;max-height:70vh}
.tr-ph-big figcaption{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 10px;font-size:var(--fs-footnote);color:var(--label-2)}
@media (prefers-reduced-motion:reduce){.tr-ph,.tr-ph img{transition:none}}

/* sheets: a code, a weigh-in */
.tr-code{display:flex;flex-direction:column;align-items:center;gap:8px;padding:6px 0 16px}
.tr-qr{width:184px;height:184px;border-radius:14px;background:#fff}
.tr-code-v{font:600 var(--fs-title3)/1.2 ui-monospace,SFMono-Regular,Menlo,monospace;letter-spacing:.06em;-webkit-user-select:all;user-select:all}
.tr-code-a{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-top:4px}
.tr-num{width:72px;text-align:end}
.tr-edit-ex{margin-top:10px;background:var(--surface-2)}
.tr-edit-h{display:flex;align-items:center;justify-content:space-between;gap:8px}
.tr-set{display:flex;align-items:center;gap:8px;min-height:44px}
.tr-set+.tr-set{border-top:var(--hair) solid var(--sep)}
.tr-set-l{flex:1;min-width:0;font-size:var(--fs-subhead);overflow-wrap:anywhere}
.tr-set .tr-num{flex:none}
.tr-pick{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px}
.tr-pick-i{display:inline-flex;align-items:center;gap:5px;min-height:36px;padding:6px 12px;border:0;border-radius:99px;background:var(--surface-2);color:var(--label);font:inherit;font-size:var(--fs-subhead);cursor:pointer;max-width:100%;overflow-wrap:anywhere;text-align:start;transition:transform 160ms var(--ease)}
.tr-pick-i .icn{color:var(--acc-ink);flex:none}
.tr-pick-i:active{transform:scale(var(--press-scale))}
@media (max-width:360px){.tr-set .tr-num{width:60px}}
.tr-weigh{display:flex;align-items:center;gap:10px;margin:6px 0 16px;font-size:var(--fs-title2)}
.tr-weigh input{font-size:var(--fs-title2);flex:1;min-width:0}

/* the member's inbox and Home's line */
.tr-inbox-list{display:flex;flex-direction:column;gap:10px;padding:10px}
.tr-inbox-list .tr-card{background:var(--surface-2)}
.tr-inbox-h{display:flex;align-items:center;gap:10px;font-size:var(--fs-callout);line-height:var(--lh-small)}
.tr-inbox-h>span:nth-child(2){flex:1;min-width:0}
.tr-inbox-i{flex:none;display:grid;place-items:center;width:30px;height:30px;border-radius:9px;color:#fff;background:var(--tint);font-size:var(--fs-subhead)}
.tr-inbox-i:where([style*="var(--green)"]){color:var(--on-green)}
.tr-inbox-l{margin:10px 0 0 40px;padding:0;list-style:none;font-size:var(--fs-subhead);display:flex;flex-direction:column;gap:3px}
.tr-inbox-p{margin:8px 0 0 40px;font-size:var(--fs-subhead);color:var(--label-2);line-height:var(--lh-small)}
.tr-quote{margin:8px 0 0 40px;padding:8px 12px;border-inline-start:3px solid var(--acc);background:var(--surface);border-radius:0 10px 10px 0;font-size:var(--fs-subhead);line-height:var(--lh-small);overflow-wrap:anywhere}
.tr-inbox .tr-code-a{justify-content:flex-start;margin:12px 0 0 40px}
.tr-inbox.new .tr-inbox-h b::after{content:'';display:inline-block;width:7px;height:7px;border-radius:50%;background:var(--blue);margin-inline-start:6px;vertical-align:middle}
.tr-notice{display:flex;align-items:center;gap:12px;width:100%;margin:-6px 0 14px;padding:11px 14px;border:0;border-radius:var(--r-card);background:var(--surface);color:inherit;font:inherit;text-align:start;cursor:pointer;
  transition:transform var(--fast) var(--ease)}
.tr-notice:active{transform:scale(var(--press-scale-card))}
.tr-notice-t{flex:1;min-width:0;font-size:var(--fs-callout);font-weight:500;line-height:var(--lh-small)}
.tr-controls .tr-chips{flex:1;min-width:0;margin:0;flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;padding:2px 0}
.tr-controls .tr-chips::-webkit-scrollbar{display:none}
.tr-sort{flex:none}
.tr-pill.more{--pill:var(--grey)}
.tr-tabs button{font-size:var(--fs-footnote)}
.tr-wo .tr-wo-a{padding:0 8px 8px;margin-top:-6px}
.tr-wo .tr-comment+.tr-wo-a{margin-top:0}
.btn.tr-danger{color:var(--red)}
.tr-foot-a{display:flex;justify-content:flex-start}

/* Stats: the all-time sums under "Lifted in total", and the cardio week card (1.4.5, Q9/Q13). */
.kpis .lifetime-sub{margin-top:2px;font-variant-numeric:tabular-nums}
.kpis .lifetime-like{margin-top:2px;color:var(--label-2);font-style:italic}
.cardio-week .cardio-num{font-size:var(--fs-title2,22px);font-weight:700;letter-spacing:-.01em;margin:4px 0 2px;font-variant-numeric:tabular-nums}
.cardio-week .cardio-done{color:var(--win-ink);margin-bottom:4px}
.cardio-week .pbar{margin:8px 0 2px}
.cardio-week .pbar i{background:var(--acc)}
.cardio-bars{position:relative;display:grid;grid-template-columns:repeat(8,minmax(0,1fr));align-items:end;gap:6px;height:64px;margin-top:12px}
.cardio-bar{display:block;height:calc(max(var(--h,0),.04) * 100%);border-radius:5px 5px 2px 2px;background:var(--surface-3);background:color-mix(in srgb,var(--acc) 34%,var(--surface-2))}
.cardio-bar.now{background:var(--acc)}
.cardio-bar.met{background:var(--acc);background:color-mix(in srgb,var(--acc) 70%,var(--surface-2))}
.cardio-bar.now.met{background:var(--acc)}
.cardio-goal{position:absolute;inset-inline:0;bottom:calc(var(--g,0) * 100%);border-top:1.5px dashed var(--sep);border-top:1.5px dashed color-mix(in srgb,var(--label) 35%,transparent);pointer-events:none}
.cardio-axis{margin-top:4px}
.cardio-week .cardio-kind{display:flex;align-items:center;gap:5px;margin-top:2px}
.cardio-week .cardio-kind .icn{font-size:var(--fs-footnote)}
/* The other goals: one small row each, the name and the numbers over a thin bar. */
.cardio-goals{list-style:none;margin:10px 0 0;padding:0;display:grid;gap:8px}
.cardio-goal-row{display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;column-gap:6px;row-gap:4px;font-size:var(--fs-footnote)}
.cardio-goal-row .icn{color:var(--label-2)}
.cardio-goal-row .cg-name{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.cardio-goal-row .cg-num{color:var(--label-2);font-variant-numeric:tabular-nums}
.cardio-week .cardio-goal-row .pbar{grid-column:1/-1;height:5px;margin:0}
.cardio-goal-row.met .cg-num{color:var(--win-ink)}

/* Plan: routines in folders (1.4.5, Q11). The folder is a quiet header that folds its routines
   away; the chevron turns with it. */
.plan-folder{display:flex;align-items:center;gap:10px;width:100%;padding:14px 4px 8px;color:var(--label-2);text-align:start;font-size:var(--fs-subhead);font-weight:600}
.plan-folder .icn{flex:none}
.plan-folder .grow{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--label)}
.plan-folder .n{font-weight:400;font-variant-numeric:tabular-nums}
.plan-folder .chev{transition:transform var(--fast) var(--ease)}
.plan-folder[aria-expanded="true"] .chev{transform:rotate(90deg)}
[dir="rtl"] .plan-folder[aria-expanded="false"] .chev{transform:rotate(180deg)}
@media (prefers-reduced-motion:reduce){.plan-folder .chev{transition:none}}

/* Tempo (#572, components/Tempo.jsx): the tag on an exercise, the picker's big readout and the
   guide's stage. The phase tints the stage so a glance from the bench says lower or lift. */
.tag.tempo-tag{border:0;font:inherit;font-size:var(--fs-caption);font-weight:600;cursor:pointer;font-variant-numeric:tabular-nums}
.tag.tempo-tag .icn{font-size:var(--fs-caption)}
.tempo-big{font-size:2.125rem;font-weight:700;letter-spacing:.04em;text-align:center;margin:4px 0 12px;font-variant-numeric:tabular-nums;color:var(--label)}
.tempo-stage{display:grid;place-items:center;gap:2px;min-height:168px;margin:6px 0 14px;padding:18px 12px;border-radius:18px;
  background:var(--surface-2);text-align:center;transition:background-color .25s ease}
.tempo-stage.ph-down{background:var(--surface-2);background:color-mix(in srgb,var(--blue) 18%,var(--surface-2))}
.tempo-stage.ph-up{background:var(--surface-2);background:color-mix(in srgb,var(--green) 20%,var(--surface-2))}
.tempo-stage.ph-bottom,.tempo-stage.ph-top{background:var(--surface-2);background:color-mix(in srgb,var(--orange) 16%,var(--surface-2))}
.tempo-phase{font-size:var(--fs-title2);font-weight:700;color:var(--label)}
.tempo-count{font-size:4rem;line-height:1;font-weight:700;font-variant-numeric:tabular-nums;color:var(--label)}
.tempo-sub{font-size:var(--fs-footnote);color:var(--label-2)}
@media (prefers-reduced-motion:reduce){.tempo-stage{transition:none}}
/* WebDAV backup (#582): the last run's line, in the warning tint when it failed. */
.intg-note.warn{color:var(--orange-ink, var(--orange))}
/* The calendar feed's address (components/CalendarFeed.jsx): readable, selectable, never wider
   than the sheet. */
.cal-url{background:var(--surface-2);border-radius:12px;padding:10px 12px;margin:4px 0 8px;user-select:all;-webkit-user-select:all}
.cal-url code{font-size:var(--fs-footnote);word-break:break-all;color:var(--label);font-family:ui-monospace,SFMono-Regular,Menlo,monospace}
/* The rep-record table of the exercise history sheet (lib/set-records.js repRecordTable): reps,
   the heaviest for that many with its date, and greyed what the best e1RM says is possible. */
.reptable{width:100%;border-collapse:collapse;font-size:var(--fs-footnote);font-variant-numeric:tabular-nums}
.reptable th,.reptable td{padding:6px 4px;text-align:start;border-bottom:var(--hair) solid var(--sep)}
.reptable thead th{font-size:var(--fs-caption);font-weight:500;color:var(--label-2);padding-top:0}
.reptable tbody th{width:3.5em;font-weight:600;color:var(--label-2)}
.reptable td:last-child{text-align:end;white-space:nowrap}
.reptable tr:last-child th,.reptable tr:last-child td{border-bottom:0}
/* Recovery in hours (Stats → Muscles → Fatigue): each tired muscle and when it is ready again.
   One line each, the wait and the clock time in tabular figures so the column reads down. */
.rec-etas{margin-top:12px;border-top:var(--hair) solid var(--sep);padding-top:8px}
.rec-etas-h{font-size:var(--fs-caption);font-weight:600;color:var(--label-2);text-transform:uppercase;letter-spacing:.04em;margin-bottom:2px}
.rec-eta{display:grid;grid-template-columns:auto 1fr auto auto;align-items:center;gap:8px;width:100%;min-height:40px;padding:6px 4px;
  border:0;border-radius:var(--r-sm);background:none;color:var(--label);font:inherit;font-size:var(--fs-footnote);text-align:start;cursor:pointer;
  font-variant-numeric:tabular-nums;transition:background var(--fast) var(--ease)}
.rec-eta:active{background:var(--press-fill)}
.rec-eta.on{background:var(--press-fill)}
.rec-eta .rec-n{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.rec-eta .rec-t{color:var(--label-2)}
.rec-eta .rec-at{color:var(--label-2);min-width:5.5em;text-align:end}
.rec-dot{width:8px;height:8px;border-radius:50%;background:var(--yellow)}
.rec-dot.fatigued{background:var(--red)}
/* Tools (Stats → More → Tools, views/Tools.jsx): one card per calculator, a headline with its
   icon, the inputs as the app's steppers, and one big answer. */
.tools-card{padding:14px 14px 12px}
.tools-h{display:flex;align-items:center;gap:8px;margin:0 0 10px;font-size:var(--fs-body);font-weight:600;letter-spacing:-.01em}
.tools-h .icn{color:var(--acc-ink);font-size:1.125rem}
.tools-sub{margin:14px 0 6px;font-size:var(--fs-subhead);font-weight:600}
.tools-chips{margin-bottom:10px;flex-wrap:wrap;overflow:visible}
/* A long exercise name (or a long translation of one) stays inside the card: one line, cut with an
   ellipsis on the name, so the chip keeps its hit area (::before) around it. */
.tools-chips .chip{flex:none;max-width:100%;display:inline-flex}
.tools-chips .chip>span{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.tools-chips .chip.add{display:inline-flex;align-items:center;gap:4px;color:var(--acc-ink)}
.tools-result{display:flex;flex-direction:column;gap:2px;padding:6px 0 2px}
.tools-big{font-size:var(--fs-title2);font-weight:600;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
.tools-tiles{margin-bottom:4px}
.tools-tiles .tile{background:var(--surface-2)}
.tools-table td:first-of-type{text-align:start}
.tools-table tbody th{width:auto;white-space:nowrap}
.tools-time{display:flex;flex-direction:column;gap:4px;flex:1;min-width:0}
.tools-time .stp-l{text-align:start}
.tools-time input{width:100%;font-variant-numeric:tabular-nums}
.tools-foot{text-align:center;margin:4px 16px 24px}

/* ---------------------------------------------------------- journal -- */
/* Stats → More → Journal (views/Journal.jsx): a feed of notes. The note is the content, so it gets
   the body size and three lines; the heading and the "where and when" line stay small. */
.journal .searchf{margin-bottom:8px}
.journal .chips{margin:0 -4px 2px}
.jn-folders .chip.on .icn:last-child{font-size:var(--fs-caption);margin-inline-start:-2px}
.jn-filters .chip .icn:last-child{font-size:var(--fs-caption);color:var(--label-3)}
.jn-filters .chip.on .icn:last-child{color:inherit}
.jn-kinds .chip .dim{font-variant-numeric:tabular-nums;margin-inline-start:2px}
.jn-save{background:transparent;box-shadow:inset 0 0 0 1px var(--sep);color:var(--acc-ink)}
.jn-group .sec{margin-top:18px}
.jn-row{align-items:flex-start}
.jn-row .lrow-i{margin-top:2px}
.jn-text{
  font-size:var(--fs-subhead);line-height:var(--lh-small);color:var(--label);margin:2px 0 3px;white-space:pre-wrap;overflow-wrap:anywhere;
  display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;
}
.jn-media{color:var(--label-3);font-size:var(--fs-footnote);flex:none;margin-top:4px}
.jn-gym .jn-i,.jn-recovery .jn-i{background:color-mix(in srgb,var(--teal) 16%,transparent);color:var(--teal-ink)}
.jn-standing .jn-i,.jn-tip .jn-i{background:color-mix(in srgb,var(--yellow) 18%,transparent);color:var(--gold-ink)}
@supports not (color: color-mix(in srgb, red 50%, blue)){.jn-gym .jn-i,.jn-recovery .jn-i,.jn-standing .jn-i,.jn-tip .jn-i{background:var(--surface-3)}}
.jn-none{text-align:center;padding:28px 12px}
.jn-view-kind{display:flex;align-items:center;gap:6px;margin-bottom:6px;text-transform:none}
.jn-view-text{font-size:var(--fs-body);line-height:1.5;white-space:pre-wrap;overflow-wrap:anywhere;user-select:text;-webkit-user-select:text;
  background:var(--surface);border-radius:12px;padding:12px 14px}
/* Settings → Data → Delete workouts only: the count, said before anything happens. */
.del-wk-count{display:flex;flex-direction:column;gap:3px;padding:12px 14px;border-radius:12px;background:var(--surface)}
.del-wk-count b{font-size:var(--fs-body);font-weight:600}
/* A check-in's blood pressure: two numbers and a slash in one row (views/Measurements.jsx). */
.measure-bp .measure-input{gap:6px}
.measure-bp .bp-slash{color:var(--label-3);font-size:var(--fs-title3)}
.measure-note{margin-top:10px}
.measure-history .measure-note-line{margin-top:6px;font-size:var(--fs-footnote);color:var(--label-2);white-space:pre-wrap;overflow-wrap:anywhere}
/* A day's recovery sessions in the day sheet (sheets.jsx DayOverride), stacked like a list. */
.day-recov{display:flex;flex-direction:column;gap:8px}
/* ---- The circuit player (components/CircuitPlayer.jsx): one clock, the whole screen ----
   Flat ground, the phase in one colour (work: the accent, rest: blue, get ready: orange), the
   numbers tabular so the clock never jitters, every control a thumb-sized target. Above the
   app, under the sheets (#modal-root, z 100), so a confirm can still open over it. */
.cp-screen{position:fixed;inset:0;z-index:95;background:var(--bg);color:var(--label);display:flex;justify-content:center;
  overflow-y:auto;overscroll-behavior:contain;outline:none;
  padding:calc(var(--sat) + 8px) 16px calc(var(--sab) + 16px);
  --cp-phase:var(--acc);animation:cp-in 260ms var(--ease)}
@keyframes cp-in{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}
.cp-body{width:100%;max-width:520px;display:flex;flex-direction:column;align-items:center;gap:14px;min-height:100%}
.cp-run.is-rest{--cp-phase:var(--blue)}
.cp-run.is-prep{--cp-phase:var(--orange)}
.cp-top{width:100%;display:grid;grid-template-columns:44px 1fr 44px;align-items:center;gap:8px;min-height:44px}
.cp-top .iconbtn{width:40px;height:40px}
.cp-top-t{text-align:center;font-size:var(--fs-subhead);font-weight:600;color:var(--label-2,var(--label-dim));font-variant-numeric:tabular-nums}
.cp-voice{position:relative;justify-self:end}
.cp-voice[aria-pressed="true"]{background:var(--acc-soft);color:var(--acc-ink)}
.cp-voice-off{position:absolute;width:22px;height:2px;background:currentColor;transform:rotate(-45deg);border-radius:1px}
.cp-num{font-variant-numeric:tabular-nums}
.cp-clock{position:relative;width:min(72vw,40vh,320px);aspect-ratio:1;display:grid;place-items:center;flex:none}
.cp-ring{position:absolute;inset:0;width:100%;height:100%;transform:rotate(-90deg)}
.cp-ring circle{fill:none;stroke-width:5}
.cp-ring-bg{stroke:var(--surface-raised)}
.cp-ring-fg{stroke:var(--cp-phase);stroke-linecap:round}
.cp-clock-in{position:relative;display:flex;flex-direction:column;align-items:center;gap:2px}
.cp-word{font-size:var(--fs-callout);font-weight:600;color:var(--cp-phase)}
.cp-time{font-size:clamp(3.5rem,19vw,6.5rem);font-weight:700;line-height:1;letter-spacing:-.04em}
.cp-cap{font-size:var(--fs-footnote);color:var(--label-dim);text-align:center}
.cp-station{width:100%;display:flex;flex-direction:column;align-items:center;gap:8px;text-align:center}
.cp-kicker{font-size:var(--fs-footnote);font-weight:600;color:var(--cp-phase)}
.cp-media{width:min(100%,46vh,320px)}
.cp-media .exmedia{border-radius:var(--r-lg)}
/* Names in the circuit timer arrive already cased (exerciseNameText): a capitalize on top turned
   your own "am Turm" into "Am Turm" and re-cased German names. */
.cp-name{margin:0;font-size:var(--fs-title2,1.375rem);line-height:var(--lh-title);letter-spacing:var(--ls-title)}
.cp-target{font-size:var(--fs-body);color:var(--label-2,var(--label-dim));font-variant-numeric:tabular-nums;min-width:7.5em}
.cp-reps{display:flex;align-items:center;gap:12px}
.cp-round-btn{width:48px;height:48px;border-radius:50%;background:var(--surface);color:var(--label);display:grid;place-items:center;font-size:var(--fs-title3);
  transition:transform var(--fast) var(--ease),background var(--fast)}
.cp-round-btn:active{transform:scale(var(--press-scale-sm))}
.cp-after{display:flex;gap:6px;font-size:var(--fs-subhead);color:var(--label-dim)}
.cp-after .cp-kicker{text-transform:none;color:var(--label-dim)}
.cp-ctrl{width:100%;display:grid;grid-template-columns:1fr 1.6fr 1fr;gap:10px;margin-top:auto;padding-top:8px}
.cp-ctrl button{min-height:64px;border-radius:var(--r-xl);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;
  font-size:var(--fs-footnote);font-weight:600;transition:transform var(--fast) var(--ease),opacity var(--fast)}
.cp-ctrl button .ic,.cp-ctrl button svg{font-size:var(--fs-title2)}
.cp-ctrl button:active:not(:disabled){transform:scale(var(--press-scale))}
.cp-ctrl button:disabled{opacity:.4}
.cp-side{background:var(--surface);color:var(--label)}
.cp-main{background:var(--cp-phase);color:var(--on-acc);font-size:var(--fs-callout)!important}
.cp-run.is-rest .cp-main,.cp-run.is-prep .cp-main{color:#fff}
.cp-stop{min-height:44px;padding:0 16px;color:var(--red);font-size:var(--fs-subhead);font-weight:500}
.cp-ready-h{margin:12px 0 0;font-size:var(--fs-large);line-height:var(--lh-tight);letter-spacing:var(--ls-large);text-align:center}
.cp-ready-s{margin:0;color:var(--label-2,var(--label-dim));font-size:var(--fs-subhead);text-align:center;display:flex;gap:6px;align-items:center;justify-content:center}
.cp-stations{list-style:none;margin:6px 0 0;padding:0;width:100%;display:flex;flex-direction:column;gap:2px;background:var(--surface);border-radius:var(--r-card);overflow:hidden}
.cp-st{display:flex;align-items:center;gap:12px;padding:10px 14px;min-height:56px}
.cp-st+.cp-st{box-shadow:inset 0 var(--hair) 0 var(--sep)}
.cp-st-m{display:flex;flex-direction:column;min-width:0}
.cp-st-n{font-weight:600}
.cp-st-s{font-size:var(--fs-footnote);color:var(--label-dim);font-variant-numeric:tabular-nums}
.cp-ready-go{width:100%;margin-top:auto;padding-top:12px}
.cp-ready-go .btn,.cp-result>.btn,.cp-ask>.btn{width:100%;min-height:56px}
.cp-ask{justify-content:center}
.cp-ask-n{font-size:5rem;font-weight:700;font-variant-numeric:tabular-nums;line-height:1}
.cp-ask-row{display:flex;gap:24px;margin-bottom:12px}
.cp-ask-row .cp-round-btn{width:64px;height:64px;font-size:1.625rem}
.cp-result-ico{font-size:3.25rem;color:var(--acc-ink);display:flex;margin-top:8px}
.cp-score{font-size:clamp(2rem,9vw,2.75rem);font-weight:700;letter-spacing:-.03em;font-variant-numeric:tabular-nums;text-align:center}
.cp-rounds,.cp-next-l{list-style:none;margin:0;padding:0;width:100%;background:var(--surface);border-radius:var(--r-card)}
.cp-rounds li,.cp-next-l li{display:flex;justify-content:space-between;gap:12px;padding:12px 14px;min-height:44px;align-items:center}
.cp-rounds li+li,.cp-next-l li+li{box-shadow:inset 0 var(--hair) 0 var(--sep)}
.cp-next{width:100%;display:flex;flex-direction:column;gap:8px}
.cp-next-h{margin:6px 2px 0;font-size:var(--fs-subhead);font-weight:600;color:var(--label-dim)}
.cp-result>.btn:last-child{margin-top:auto}
@media (prefers-reduced-motion: reduce){.cp-screen{animation:none}}
@media (max-height:640px){.cp-media{width:min(100%,34vh)}.cp-clock{width:min(60vw,32vh)}}
/* The circuit's card in the workout (views/Workout.jsx CircuitCard). */
.cc{display:flex;align-items:center;gap:12px;padding:12px 14px;margin:0 0 10px;border-radius:var(--r-card);background:var(--acc-soft)}
.cc-m{flex:1;min-width:0;display:flex;flex-direction:column;gap:2px}
.cc-t{font-weight:600;font-variant-numeric:tabular-nums}
.cc-s{font-size:var(--fs-footnote);color:var(--label-2,var(--label-dim))}
.cc .btn{flex:none}
/* A saved workout's circuits (components/CircuitCard.jsx CircuitResults). */
.cr{display:flex;flex-direction:column;gap:8px;margin:0 0 12px;text-align:start}
.cr-i{padding:12px 14px;border-radius:var(--r-card);background:var(--surface)}
.cr-h{display:flex;align-items:center;gap:6px;font-size:var(--fs-footnote);font-weight:600;color:var(--acc-ink)}
.cr-v{font-size:var(--fs-title3,1.25rem);font-weight:700;font-variant-numeric:tabular-nums;margin-top:2px}
.cr-s{font-size:var(--fs-footnote);color:var(--label-2,var(--label-dim));font-variant-numeric:tabular-nums;margin-top:2px}
.cr-s.accent{color:var(--acc-ink)}
/* Favourite routines (#327): the starred ones under their own quiet heading on Plan. */
.plan-favs-h{display:flex;align-items:center;gap:2px;margin:4px 2px 8px}
/* The skill ladder's next rung under the progression line (views/Workout.jsx LadderNext). */
.ladder-next{display:flex;align-items:center;gap:10px;margin:6px 0 0;padding:10px 12px;border-radius:var(--r);background:var(--acc-soft);color:var(--label)}
.ladder-next .grow{display:grid;gap:1px;min-width:0}
.ladder-next b{font-weight:600;font-size:var(--fs-callout);overflow-wrap:anywhere}
.ladder-next-i{flex:none;color:var(--acc-ink);font-size:var(--fs-title3)}
.ladder-next-ok{flex:none;color:var(--green)}
/* The session builder (components/SessionBuilder.jsx): a duration switch, the picks as a plain
   list with why each is there, the total, then Start and the two quieter actions. */
.mx-build{margin-top:12px}
.sb-note{display:flex;align-items:flex-start;gap:8px;margin-top:12px;padding:10px 12px;border-radius:var(--r);background:var(--surface);color:var(--label-2);line-height:var(--lh-small);text-wrap:pretty}
.sb-note .icon,.sb-note svg{flex:none;margin-top:1px}
.sb-item .ss{white-space:normal}
.sb-total{margin:10px 2px 0}
.sb-actions{display:grid;gap:8px;margin-top:16px}
.sb-actions-2{display:grid;grid-template-columns:1fr 1fr;gap:8px;align-items:stretch}
/* Skill ladders (components/Ladders.jsx): each chain a card, its rungs a vertical track with a dot
   per rung, filled once reached, the next one ringed in the accent. Shapes as well as colour. */
.ladder-card h3{font-size:var(--fs-title3)}
.ladder-steps{list-style:none;margin:12px 0 0;padding:0;display:grid;gap:2px;position:relative}
.ladder-step button{display:flex;align-items:center;gap:12px;width:100%;min-height:40px;padding:6px 8px;border:0;border-radius:10px;background:none;color:var(--label);font:inherit;text-align:start;cursor:pointer;touch-action:manipulation;transition:background var(--fast)}
.ladder-step button:active{background:var(--press-fill)}
.ladder-dot{flex:none;display:grid;place-items:center;width:20px;height:20px;border-radius:50%;box-shadow:inset 0 0 0 1.5px var(--label-3);font-size:var(--fs-caption);color:var(--on-acc);--icon-stroke:2.6}
.ladder-step.is-done .ladder-dot{background:var(--acc);box-shadow:none}
.ladder-step.is-next .ladder-dot{box-shadow:inset 0 0 0 2.5px var(--acc)}
.ladder-step.is-todo .ladder-n{color:var(--label-2)}
.ladder-n{flex:1;min-width:0;font-size:var(--fs-subhead);line-height:var(--lh-small)}
.ladder-step.is-next .ladder-n{font-weight:600}
.ladder-tag{flex:none;font-size:var(--fs-caption);font-weight:600;color:var(--acc-ink)}
.ladder-edit-list{list-style:none;padding:0}
.ladder-num{flex:none;width:22px;text-align:center;color:var(--label-2);font-variant-numeric:tabular-nums}
/* Your own kit (components/KitChips.jsx): the chips, then a field with a plus to name a new one. */
.kit-add{display:flex;align-items:center;gap:8px}
.kit-add .input{flex:1;min-width:0}

/* Settings → About & updates → Network log (views/NetworkLog.jsx): the count first, big, then who. */
.netlog-hero{display:flex;flex-direction:column;align-items:center;text-align:center;gap:6px;padding:8px 16px 22px}
.netlog-ico{display:grid;place-items:center;width:52px;height:52px;border-radius:16px;background:rgba(48,209,88,.16);background:color-mix(in srgb, var(--green) 16%, transparent);color:var(--green);font-size:1.625rem}
.netlog-n{font-size:var(--fs-title2);font-weight:700;letter-spacing:-.01em;font-variant-numeric:tabular-nums;margin-top:6px}
.netlog-lead{margin:0;max-width:34ch;font-size:var(--fs-subhead);color:var(--label-2);line-height:1.4;text-wrap:pretty}
.netlog-url{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:var(--fs-footnote);word-break:break-all}

/* Settings → Look & Home → Motion: Less (lib/display-prefs.js), the app's own Reduce Motion. */
.reduce-motion *, .reduce-motion *::before, .reduce-motion *::after{animation-duration:.01ms !important;animation-iteration-count:1 !important;transition-duration:.01ms !important;scroll-behavior:auto !important}

/* Settings → Timer alerts → Voice (components/VoiceSettings.jsx): speed and pitch as a slider under
   the row's title, with its value beside the title and the two ends named under the track; a
   line of your own as a field with its play and bin buttons; the record row while it records. */
.voice-sld{align-items:flex-start}
.voice-sld .lrow-i{margin-top:1px}
.voice-sld .lrow-m{gap:4px;min-width:0}
.voice-sld-h{display:flex;align-items:baseline;justify-content:space-between;gap:12px}
.voice-sld-h .lrow-v{font-variant-numeric:tabular-nums;color:var(--label-2)}
.voice-sld-ends{display:flex;justify-content:space-between;font-size:var(--fs-caption, 12px);color:var(--label-2)}
.voice-line{gap:6px;padding-block:8px}
.voice-line .field{flex:1;min-width:0;background:var(--surface-2)}
.voice-rec .lrow-i{animation:voice-rec-pulse 1.2s var(--ease) infinite alternate}
@keyframes voice-rec-pulse{from{opacity:1}to{opacity:.55}}
@media (prefers-reduced-motion:reduce){.voice-rec .lrow-i{animation:none}}

/* Settings → Look & Home → Text size (components/DisplayRows.jsx): the preview over the choices,
   a set row's three lines in the app's own roles, so it grows exactly as the app does. */
.tsz-preview{background:var(--surface);border-radius:var(--r-card);padding:12px 16px;margin-bottom:14px;text-align:start;overflow-wrap:anywhere}
.tsz-p-t{font-size:var(--fs-title3);line-height:var(--lh-title);font-weight:600;letter-spacing:var(--ls-title)}
.tsz-p-s{font-size:var(--fs-subhead);color:var(--label-2);margin-top:2px;font-variant-numeric:tabular-nums}
.tsz-p-f{font-size:var(--fs-footnote);color:var(--label-3);margin-top:6px}

/* A workout that ended by itself (sheets.jsx AutoEndedNote): on the summary and in History. */
.auto-ended{display:flex;align-items:center;gap:10px;flex-wrap:wrap;text-align:start;background:var(--surface);border-radius:var(--r-card);padding:10px 12px;margin:4px 0 12px}
.auto-ended-i{flex:none;font-size:var(--fs-title3);color:var(--label-2)}
.auto-ended-m{flex:1 1 12rem;min-width:0}
.auto-ended-t{font-size:var(--fs-subhead);font-weight:600}
.auto-ended-s{font-size:var(--fs-footnote);color:var(--label-2);margin-top:2px}
.auto-ended .btn{flex:none;margin-inline-start:auto}

/* "Still training?" / "Looks like you left the gym" (components/ForgottenPrompt.jsx). */
.fgt{text-align:center;padding:6px 2px 2px}
.fgt-i{display:grid;place-items:center;width:52px;height:52px;margin:0 auto 10px;border-radius:99px;background:var(--acc-soft);color:var(--acc-ink);font-size:var(--fs-title2)}
.fgt h3{margin:0 0 6px}
.fgt-s{color:var(--label-2);font-size:var(--fs-subhead);line-height:1.35;margin:0 auto 16px;max-width:30rem}
.fgt-b{display:flex;flex-direction:column;gap:8px}
.fgt-b .btn{width:100%}

/* Resistance bands (components/Bands.jsx): each chip wears its band's own colour, a dot at rest
   and a tinted fill with a ring of that colour once picked, so the colour is the meaning. */
.bandchips{display:flex;flex-wrap:wrap;gap:6px;margin:2px 0 8px 32px}
.bandchips.plan{margin-left:0}
.chip.band{display:inline-flex;align-items:center;gap:6px;box-shadow:inset 0 0 0 1px transparent}
.chip.band.on-band{background:var(--surface-3);background:color-mix(in srgb,var(--band) 22%,var(--surface));box-shadow:inset 0 0 0 1.5px var(--band);font-weight:600}
.bandchips .chip.add{display:inline-flex;align-items:center;gap:4px;color:var(--acc-ink)}
.bandchips .chip.add svg{width:13px;height:13px}
.settag{color:var(--tag);font-size:.72em;margin-inline-start:3px;line-height:1;vertical-align:.12em}
.wd-set .settag{margin-inline-start:6px}
.settag.big{font-size:1.25rem;margin:0;vertical-align:0}
.chip.band .band-lvl{color:var(--label-2);font-weight:500}
.chip.band .band-lvl::before{content:'·';margin-inline-end:6px;color:var(--label-3)}
.focus-bands{margin:10px 0 2px}
.banddot{width:10px;height:10px;border-radius:50%;background:var(--band);flex:none;box-shadow:inset 0 0 0 1px var(--sep);box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--label) 18%,transparent)}
.banddot.big{width:16px;height:16px}
.banddots{display:inline-flex;gap:3px;vertical-align:middle;margin-left:4px}
.bandrow{display:flex;flex-wrap:wrap;align-items:center;gap:4px;padding:4px 8px;border-bottom:1px solid var(--sep)}
.bandrow:last-child{border-bottom:0}
.bandrow-main{flex:1;display:flex;align-items:center;gap:10px;min-height:44px;text-align:left;min-width:0}
.bandrow-name{flex:1;min-width:0;overflow-wrap:anywhere}
.bandedit{flex-basis:100%;display:grid;gap:10px;padding:4px 0 12px}
.bandswatches{display:flex;flex-wrap:wrap;gap:10px}
.bandswatch{width:32px;height:32px;border-radius:50%;background:var(--band);box-shadow:inset 0 0 0 1px var(--sep);box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--label) 18%,transparent);transition:transform var(--fast) var(--ease)}
.bandswatch:active{transform:scale(var(--press-scale))}
.bandswatch.on{box-shadow:0 0 0 2px var(--bg),0 0 0 4px var(--band)}
@supports not (color: color-mix(in srgb, red 50%, blue)){.chip.band.on-band{background:var(--surface-3)}}
/* ------------------------------------------------- the live widget (v1.4.5) -- */
/* Settings > Workout > Live widget (components/LiveWidgetSettings.jsx) and its previews
   (components/LiveGlance.jsx): the platforms' own surfaces, drawn as close as the web gets, from
   the payload the phone gets. System type, tabular numbers, the accent on the clock and the one
   primary button (dark text on a green fill). */
.gl-settings{display:flex;flex-direction:column}
.gl-preview-head{display:flex;flex-direction:column;gap:12px;margin:4px 0 8px}
.gl-surface,.gl-kinds,.gl-moments{width:100%}
.gl-kinds button span{font-size:var(--fs-footnote)}
/* Five kinds share 358px at 390 wide: a long single word ("Bæreøvelser", "Transportes") ran out of
   its segment and into the next one (QA 1.4.5, Danish). Tighter sides, and a word that still does
   not fit breaks, hyphenated where the language allows. */
.gl-kinds button{padding-inline:3px}
.gl-kinds button span{min-width:0;text-align:center;hyphens:auto;overflow-wrap:anywhere}
/* The same for the surfaces (three on the web: "Dynamic Island" took two lines and pushed out of
   its segment) and the moments ("Your workout" makes four while a workout runs). */
.gl-surface button,.gl-moments button{padding-inline:4px}
.gl-surface button span,.gl-moments button span{min-width:0;text-align:center;hyphens:auto;overflow-wrap:anywhere;line-height:1.15}
/* The moments under the preview: the app's own segmented control (the lime chips are gone), a
   little taller than usual so the pinned block keeps a full-size target. */
.gl-moments button{min-height:36px}
.gl-moments button::before{inset:-4px 0}
.gl-lede{margin:0 4px 14px;color:var(--label-2);font-size:var(--fs-footnote);line-height:var(--lh-small)}
/* The preview stays in view while the switches scroll under it (StickyPreview): pinned under the
   status bar on the page's own frosted ground, edge to edge. Pinned, it drops the wallpaper's clock
   and tightens; on a short phone it is compact from the start, so it never eats the screen. */
.gl-sticky-mark{height:1px;margin-bottom:-1px}
.gl-sticky{position:sticky;top:calc(var(--sat) + var(--conn));z-index:15;display:flex;flex-direction:column;gap:10px;
  margin:0 calc(-1 * var(--pad)) 12px;padding:6px var(--pad) 10px;
  background:var(--bg);background:color-mix(in srgb,var(--bg) 94%,transparent);
  -webkit-backdrop-filter:saturate(180%) blur(10px);backdrop-filter:saturate(180%) blur(10px)}
.gl-sticky.stuck{box-shadow:0 1px 0 var(--sep)}
.gl-sticky.stuck .gl-wall-time{display:none}
.gl-sticky.stuck .gl-stage{min-height:0;padding-top:8px}
@media (max-height:760px){
  .gl-sticky .gl-wall-time{display:none}
  .gl-sticky .gl-stage{min-height:0;padding-top:8px}
}
/* A very short screen (a phone on its side, a split view): the block scrolls with the page. */
@media (max-height:599px){.gl-sticky{position:static}}
/* Keyboard focus and a search hit never land under the pinned block (its height, set by StickyPreview). */
.gl-settings .lrow,.gl-settings .seg{scroll-margin-top:calc(var(--gl-stuck,280px) + 8px)}
@media (prefers-reduced-motion:no-preference){.gl-sticky .gl-stage{transition:padding-top var(--fast,160ms) var(--ease,ease-out)}}
@supports not ((backdrop-filter:blur(1px)) or (-webkit-backdrop-filter:blur(1px))){.gl-sticky{background:var(--bg)}}
/* The status card: the master switch, what is in the way (label-coloured words beside the orange
   sign, never orange words alone), and "Try it" as a row like Voice's. */
.gl-status{margin-top:4px}
.gl-warn .lrow-t{font-size:var(--fs-subhead);line-height:1.3}
.gl-try:not(.tap) .lrow-t{color:var(--label-2)}
/* The strip of the workout screen, under its own switch. */
.gl-strip-demo{position:relative;padding:12px 16px 14px}
.gl-strip-demo::before{content:'';position:absolute;top:0;inset-inline:16px 0;height:1px;background:var(--sep);transform:scaleY(.5)}
.gl-look{padding:12px 16px}
.gl-look .seg{width:100%}

/* The stage: a Lock Screen's wallpaper, the top of the screen for the island, the shade. */
.gl-stage{--gl-wall:#e4e7ed;--gl-mat:rgba(255,255,255,.82);--gl-ink:#0c0e12;--gl-ink-2:rgba(12,14,18,.62);--gl-btn:rgba(12,14,18,.08);
  border-radius:var(--r-xl);padding:14px 6px 8px;background:var(--gl-wall);display:flex;flex-direction:column;align-items:stretch;gap:10px;
  font-family:-apple-system,system-ui,sans-serif;min-height:228px;justify-content:flex-end;position:relative}
/* The card in its place: at the foot of the wallpaper, under the top of the screen for the island.
   .gl-fit keeps the tallest card drawn so far (GlancePreview), so the list under it stays put. */
.gl-fit{display:flex;flex-direction:column;justify-content:flex-end}
.gl-stage-island .gl-fit{justify-content:flex-start}
/* Another moment or surface: the whole card fades in. A part that joins a card already there (a
   chip, a button, the record line) fades and grows a touch; a part that leaves just goes. */
.gl-fit{animation:gl-in 160ms var(--ease,ease-out)}
@keyframes gl-in{from{opacity:0}}
.gl-settled :is(.gl-chip,.gl-btn,.gl-note,.gl-still,.gl-and-img,.gl-elapsed,.gl-since,.gl-bar,.gl-step,.gl-and-acts>span){transition:opacity 180ms cubic-bezier(.23,1,.32,1),transform 180ms cubic-bezier(.23,1,.32,1)}
@starting-style{.gl-settled :is(.gl-chip,.gl-btn,.gl-note,.gl-still,.gl-and-img,.gl-elapsed,.gl-since,.gl-bar,.gl-step,.gl-and-acts>span){opacity:0;transform:scale(.96)}}
@media (prefers-reduced-motion:reduce){
  @starting-style{.gl-settled :is(.gl-chip,.gl-btn,.gl-note,.gl-still,.gl-and-img,.gl-elapsed,.gl-since,.gl-bar,.gl-step,.gl-and-acts>span){transform:none}}
}
/* Switched off on this phone: the drawing steps back and says so. */
.gl-stage>:not(.gl-off){transition:opacity 200ms ease}
.gl-stage.off>:not(.gl-off){opacity:.4}
.gl-off{position:absolute;inset-inline:0;top:50%;transform:translateY(-50%);margin:auto;width:max-content;max-width:80%;padding:6px 16px;border-radius:99px;
  background:var(--surface);color:var(--label);font-size:var(--fs-subhead);font-weight:600;box-shadow:0 2px 10px rgba(0,0,0,.18)}
:root:not([data-theme="light"]) .gl-stage{--gl-wall:#151820;--gl-mat:rgba(44,46,52,.92);--gl-ink:#f2f4f8;--gl-ink-2:rgba(242,244,248,.62);--gl-btn:rgba(255,255,255,.12)}
.gl-stage-island{justify-content:flex-start;background:var(--surface-2);min-height:0}
.gl-stage-android{background:var(--surface-2);min-height:0;padding:12px}
.gl-stage-app{min-height:0;background:var(--bg);padding:0}
.gl-wall-time{align-self:center;font-size:3.25rem;line-height:1;font-weight:700;letter-spacing:-.02em;color:var(--gl-ink);opacity:.9;margin:4px 0 auto;font-variant-numeric:tabular-nums}

/* The Lock Screen: at most 160 points tall on the phone, so the same here. */
.gl-lock{box-sizing:border-box;max-height:160px;min-height:120px;padding:14px;border-radius:22px;background:var(--gl-mat);color:var(--gl-ink);
  display:flex;flex-direction:column;gap:6px;overflow:hidden}
.gl-top{display:flex;align-items:flex-start;gap:10px;min-width:0}
.gl-head{display:flex;flex-direction:column;min-width:0;flex:1}
.gl-title{font-size:1.0625rem;font-weight:600;line-height:1.25;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.gl-sub{font-size:.8125rem;line-height:1.3;color:var(--gl-ink-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.gl-strong{color:var(--gl-ink);font-weight:600;font-variant-numeric:tabular-nums}
.gl-kicker{font-size:.6875rem;font-weight:600;line-height:1.2;color:var(--gl-ink-2)}
.gl-bigrow{display:flex;align-items:baseline;gap:10px;min-width:0}
.gl-bigrow .gl-sub{margin-inline-start:auto;flex:none}
.gl-big-long{font-size:1.25rem}
/* The numbers are never cut: the set's line beside them gives way first (flex:none here). */
.gl-big{flex:none;font-size:1.625rem;font-weight:700;line-height:1.1;letter-spacing:-.01em;font-variant-numeric:tabular-nums;white-space:nowrap;unicode-bidi:plaintext}
/* unicode-bidi:plaintext: "80 kg × 8" keeps its order in a right-to-left language, as the phone's
   own text does (the page's direction turned it into "kg × 8 80" in Arabic). */
.gl-bigline{display:flex;align-items:baseline;gap:8px;min-width:0;margin-top:2px}
.gl-bigline .gl-big{font-size:1.375rem}
.gl-bigline .gl-sub{min-width:0}
.gl-top-line{align-items:center}
.gl-top-line .gl-title{flex:1;min-width:0}
/* iOS's steppers: − and + beside the weight and the reps, in place of the big line. */
.gl-steps{display:flex;align-items:center;gap:6px;min-width:0}
.gl-step{display:inline-flex;align-items:center;gap:4px;flex:none}
.gl-step-btn{height:30px;min-width:30px;padding:0}
.gl-step-v{font-size:1.1875rem;font-weight:700;font-variant-numeric:tabular-nums;white-space:nowrap;letter-spacing:-.01em}
.gl-step-x{color:var(--gl-ink-2);font-weight:600;margin-inline-end:2px}
.gl-step-sub{margin-inline-start:auto;min-width:0}
.gl-since{display:inline-flex;align-items:center;gap:3px;margin-top:2px;font-size:.75rem;font-weight:600;color:var(--gl-ink-2);font-variant-numeric:tabular-nums}
.gl-primary.gl-icon-only{padding:0 12px}
.gl-timer{display:flex;flex-direction:column;flex:none}
.gl-timer.end{align-items:flex-end}
.gl-countdown{font-size:2.125rem;font-weight:700;line-height:1;letter-spacing:-.02em;font-variant-numeric:tabular-nums;color:var(--acc-ink)}
.gl-countdown.sm{font-size:1.375rem}
.gl-split{gap:16px;align-items:center}
.gl-elapsed{flex:none;display:inline-flex;align-items:center;gap:4px;font-size:.875rem;font-weight:600;font-variant-numeric:tabular-nums;color:var(--gl-ink-2)}
.gl-chips{display:flex;flex-wrap:nowrap;gap:4px 12px;min-width:0;overflow:hidden}
.gl-chip{flex:none;display:inline-flex;align-items:center;gap:4px;font-size:.8125rem;line-height:1.3;font-weight:500;color:var(--gl-ink-2);white-space:nowrap;font-variant-numeric:tabular-nums}
.gl-heart{color:#ff375f;font-size:.75rem}
/* The record hint shares the chips' line on the Lock Screen (WidgetViews.swift GlanceChips: one
   line, never two), in their type and colour. It is the part that gives way: the chips keep their
   words, the hint ends in an ellipsis, as the phone cuts it. */
.gl-note{flex:1 1 0;display:flex;align-items:center;gap:4px;min-width:0;font-size:.8125rem;line-height:1.3;font-weight:500;color:var(--gl-ink-2);white-space:nowrap;overflow:hidden}
.gl-note .icn{flex:none}
.gl-note span{min-width:0;overflow:hidden;text-overflow:ellipsis}
/* The same numbers where they are small: beside a rest's clock, in the island, in a stepper. Each
   is a text of its own on the phone, so it reads left to right in Arabic too ("kg × 8 80" before). */
.gl-strong,.gl-isl-big,.gl-step-v{unicode-bidi:plaintext}
/* Left to right inside, but still at the leading edge of a right-to-left card. */
[dir="rtl"] :is(.gl-big,.gl-strong,.gl-isl-big){text-align:right}
.gl-foot{display:flex;align-items:center;gap:8px;margin-top:auto;min-width:0}
.gl-bar{flex:1;min-width:24px;height:6px;border-radius:3px;background:var(--gl-btn);overflow:hidden}
.gl-bar i{display:block;height:100%;background:var(--acc);border-radius:3px}
.gl-count{font-size:.75rem;font-weight:600;color:var(--gl-ink-2);font-variant-numeric:tabular-nums;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;min-width:0;flex:0 1 auto}
.gl-fill{flex:1}
.gl-btns{display:flex;gap:6px;margin-inline-start:auto;flex:none}
.gl-btn:not(.gl-primary){padding:0 8px;min-width:34px}
.gl-btn{display:inline-flex;align-items:center;justify-content:center;gap:4px;height:34px;min-width:38px;padding:0 10px;border-radius:99px;box-sizing:border-box;
  font-size:.875rem;font-weight:600;background:var(--gl-btn);color:var(--acc-ink)}
.gl-btn-sub{font-size:.625rem;opacity:.8}
.gl-primary{background:var(--acc);color:var(--on-acc);padding:0 14px}
.gl-still{flex:none;border-radius:9px;overflow:hidden;background:#fff;display:block}
.gl-still img,.gl-and-img img{width:100%;height:100%;object-fit:contain;display:block}
/* No picture to show (a build without the media): a quiet tile with the picture glyph. */
.gl-still-none,.gl-and-img.gl-still-none{background:var(--gl-btn);color:var(--gl-ink-2);display:inline-flex;align-items:center;justify-content:center}

/* The Dynamic Island: black, white type, whatever the theme. */
.gl-cap{align-self:center;color:var(--label-2);font-size:var(--fs-footnote);line-height:1.3;text-align:center;font-family:inherit}
.gl-cap+.gl-pill,.gl-cap+.gl-island{margin-top:-6px}
.gl-island-wrap{display:flex;flex-direction:column;align-items:center;gap:12px;--gl-ink:#fff;--gl-ink-2:rgba(235,235,245,.62);--gl-btn:rgba(255,255,255,.14)}
.gl-pill{display:flex;align-items:center;gap:8px;width:236px;height:37px;padding:0 12px;border-radius:99px;background:#000;color:#fff;box-sizing:border-box}
.gl-pill-side{flex:1;display:flex;align-items:center;min-width:0;font-size:.8125rem;font-weight:700;font-variant-numeric:tabular-nums;color:var(--acc)}
.gl-pill-side.end{justify-content:flex-end}
.gl-cam{width:86px;height:24px;border-radius:99px;background:#111;flex:none}
.gl-island{width:100%;box-sizing:border-box;padding:16px 18px 14px;border-radius:44px;background:#000;color:#fff;display:flex;flex-direction:column;gap:8px}
.gl-isl-row{display:flex;align-items:flex-start;gap:12px}
.gl-isl-big{font-size:1.0625rem;font-weight:700;font-variant-numeric:tabular-nums;white-space:nowrap;flex:none}
.gl-island .gl-countdown{color:var(--acc)}
.gl-island .gl-btn{color:var(--acc)}
.gl-island .gl-primary{color:var(--on-acc)}

/* Android's notification: Material type, actions as words. */
.gl-android{padding:14px 16px 12px;border-radius:24px;background:var(--surface);color:var(--label);display:flex;flex-direction:column;gap:8px;font-family:Roboto,system-ui,sans-serif;--gl-btn:var(--surface-2)}
.gl-and-head{display:flex;align-items:center;gap:6px;font-size:.75rem;color:var(--label-2)}
.gl-and-head .icn{color:var(--acc-ink)}
.gl-and-clock{margin-inline-start:auto;font-variant-numeric:tabular-nums;color:var(--acc-ink);font-weight:600}
.gl-and-body{display:flex;gap:12px;align-items:center}
.gl-and-m{flex:1;min-width:0}
.gl-and-title{font-size:.9375rem;font-weight:600;line-height:1.3}
.gl-and-text{font-size:.875rem;color:var(--label-2);line-height:1.35;overflow-wrap:anywhere}
.gl-and-img{width:44px;height:44px;border-radius:50%;background:#fff;flex:none;display:block;overflow:hidden}
.gl-and-acts{display:flex;flex-wrap:wrap;gap:4px 20px;padding-top:2px;font-size:.875rem;font-weight:600;color:var(--acc-ink)}

/* The strip on the workout screen (components/LiveCard.jsx). */
.gl-card{padding:12px 14px;--gl-ink:var(--label);--gl-ink-2:var(--label-2)}
.gl-card-preview{margin:0}
.gl-strip{display:flex;flex-direction:column;gap:4px;min-width:0}
.gl-strip .gl-chips{flex-wrap:wrap}
.gl-strip-next{display:flex;flex-direction:column;min-width:0}
.gl-strip-name{font-size:var(--fs-subhead);font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.gl-strip-empty{margin:0;color:var(--label-2);font-size:var(--fs-footnote)}

/* ---------------------------------------------------------- brand lockup -- */
/* The openGym logo (components/BrandLogo.jsx, assets/logo): brand colours whatever the accent, the
   type 700 with tight tracking, the mark 1.07em high with its middle 0.36em over the baseline. */
.brand-lockup{display:inline-block;font-weight:700;letter-spacing:-.036em;line-height:1.1;white-space:nowrap;unicode-bidi:isolate;direction:ltr}
.brand-lockup-mark{display:inline-block;height:1.07em;width:calc(1.07em * 352 / 174);vertical-align:-.175em;margin-inline-end:.2em;fill:#a3e635}
.brand-lockup-open{color:#eef1f6}
.brand-lockup-gym{color:#a3e635}
:root[data-theme="light"] .brand-lockup-open{color:#12151b}

/* Add set / Warm-up / Remove: 44px tall, the leading glyph on the card's content edge; wrapped siblings share the same edge */
.wk-add{min-height:44px;margin-inline-start:-14px}
/* Money Manager: finance screens using the openGym primitives above. */
[hidden] { display:none !important; }
#app { max-width:560px; }
#tabbar { max-width:560px; margin-inline:auto; }
#tabbar button { min-width:0; min-height:45px; }
.mm-shared-context { margin-bottom:12px; }
.mm-page .card + .card, .mm-page .card + .group, .mm-page .group + .card { margin-top:12px; }
.mm-page .card { margin-bottom:0; }
.mm-page .hdr { align-items:center; }
.mm-card-head, .mm-between, .mm-actions { display:flex; align-items:center; gap:10px; }
.mm-card-head, .mm-between { justify-content:space-between; }
.mm-card-head h2, .mm-section h2, .mm-card-title { margin:0; color:var(--label); font-size:var(--fs-body); font-weight:600; text-transform:none; letter-spacing:var(--ls-body); }
.mm-card-head + *, .mm-between + .mm-gap { margin-top:12px; }
.mm-tile { flex:none; width:34px; height:34px; border-radius:9px; display:grid; place-items:center; background:var(--surface-2); color:var(--label); }
.mm-tile .icn { font-size:1.15rem; }
.mm-tile[data-color] { background:color-mix(in srgb,var(--mm-color,var(--acc)) 20%,var(--surface-2)); color:var(--mm-ink,var(--acc-ink)); }
[data-color="sky"] { --mm-color:var(--blue); --mm-ink:var(--blue); }
[data-color="orange"] { --mm-color:var(--orange); --mm-ink:var(--orange-ink); }
[data-color="violet"] { --mm-color:var(--purple); --mm-ink:var(--purple); }
[data-color="pink"] { --mm-color:var(--pink); --mm-ink:var(--pink); }
[data-color="red"] { --mm-color:var(--red); --mm-ink:var(--red-ink,var(--red)); }
[data-color="teal"] { --mm-color:var(--teal); --mm-ink:var(--teal-ink,var(--teal)); }
[data-color="gold"] { --mm-color:var(--yellow); --mm-ink:var(--gold-ink); }
:root[data-theme="light"] [data-color="violet"] { --mm-ink:#8944ab; }
:root[data-theme="light"] [data-color="sky"] { --mm-ink:#0062cc; }
:root[data-theme="light"] [data-color="pink"] { --mm-ink:#a70545; }
:root[data-theme="light"] [data-color="teal"] { --mm-ink:#007184; }
.mm-day-caption { min-height:27px; padding:4px 0; text-align:center; }
.mm-week-head { margin:-4px 0 2px; }
.mm-week-head .iconbtn { background:transparent; }
.week .wday { min-width:0; }
.week .wday .num { width:31px; height:31px; display:grid; place-items:center; margin:2px auto; }
.week .wday.on:not(.today) .num { border-radius:50%; background:var(--surface-3); font-weight:600; }
.mm-snapshot { display:flex; align-items:center; gap:12px; width:100%; min-height:58px; background:var(--surface-2); border-radius:var(--r); padding:10px 12px; text-align:start; }
.mm-snapshot:active { background:var(--surface-3); }
.mm-snapshot .mm-tile { background:var(--acc); color:var(--on-acc); }
.mm-snapshot .mm-cta { flex:none; padding:4px 8px; border-radius:7px; background:var(--acc-soft); color:var(--acc-ink); font-size:var(--fs-footnote); font-weight:600; }
.mm-snapshot-art { display:flex; flex:none; align-items:center; padding-inline-start:4px; }
.mm-snapshot-art .mm-mini { position:relative; margin-inline-start:-4px; transform:rotate(-9deg) translateY(3px); }
.mm-snapshot-art .mm-mini + .mm-mini { transform:rotate(9deg) translateY(-4px); }
.mm-mini { width:27px; height:27px; display:grid; place-items:center; flex:none; border-radius:8px; color:var(--mm-ink,var(--acc-ink)); background:color-mix(in srgb,var(--mm-color,var(--acc)) 20%,var(--surface-2)); }
.mm-mini .icn { font-size:16px; }
.mm-snapshot-art .mm-mini { box-shadow:0 0 0 1px var(--surface-2); }
.mm-balance-head { display:flex; justify-content:space-between; align-items:center; gap:9px; }
.mm-balance-head .iconbtn { background:var(--surface-2); }
.mm-wallet-art { position:relative; width:74px; height:52px; flex:none; color:var(--mm-ink,var(--acc-ink)); isolation:isolate; }
.mm-wallet-art::before { content:""; position:absolute; inset:6px; background:radial-gradient(ellipse,color-mix(in srgb,var(--mm-color,var(--acc)) 28%,transparent),transparent 72%); }
.mm-wallet-art .mm-mini { position:absolute; width:39px; height:29px; right:22px; bottom:11px; transform:rotate(-13deg); box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--mm-color,var(--acc)) 16%,transparent); }
.mm-wallet-art .mm-mini + .mm-mini { right:8px; bottom:8px; transform:rotate(11deg); background:color-mix(in srgb,var(--mm-color,var(--acc)) 27%,var(--surface-2)); }
.mm-wallet-art > .icn { position:absolute; top:0; right:2px; font-size:17px; }
.mm-wallet-art.small { width:45px; height:34px; }
.mm-wallet-art.small .mm-mini { width:28px; height:23px; bottom:6px; right:16px; border-radius:6px; }
.mm-wallet-art.small .mm-mini + .mm-mini { right:4px; bottom:4px; }
.mm-wallet-art.small > .icn { display:none; }
.mm-hint.mm-cashflow-label { display:flex; align-items:center; gap:6px; }
.mm-cashflow-label .mm-mini { width:20px; height:20px; border-radius:6px; }
.mm-cashflow-label .icn { font-size:13px; }
.mm-budget-summary { background:var(--surface); background:linear-gradient(130deg,color-mix(in srgb,var(--yellow) 9%,var(--surface)),var(--surface) 68%); }
.mm-budget-summary .mm-card-head > .mm-actions { min-width:0; }
.mm-budget-shortcut { display:flex; gap:9px; align-items:center; padding:8px 0 4px; }
.mm-budget-shortcut + .mm-budget-shortcut { margin-top:1px; }
.mm-budget-shortcut .mm-pbar { margin-top:6px; height:5px; }
.mm-budget-shortcut .mm-hint { white-space:nowrap; }
.mm-budget-shortcut .mm-between { align-items:baseline; }
.mm-grow { min-width:0; flex:1; overflow-wrap:anywhere; }
.mm-meta, .mm-hint { display:block; font-size:var(--fs-footnote); color:var(--label-2); line-height:var(--lh-small); }
.mm-meta { margin-top:2px; }
.mm-value { font-size:clamp(1.7rem,8vw,2.4rem); line-height:1.12; font-weight:700; letter-spacing:-.04em; overflow-wrap:anywhere; }
.mm-token { color:var(--acc-ink); }
.mm-warning { color:var(--orange-ink,var(--orange)); }
.mm-income { color:var(--green-ink,var(--acc-ink)); }
.mm-danger { color:var(--red-ink,var(--red)); }
.mm-split { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); margin:13px -16px -16px; border-top:var(--hair) solid var(--sep); }
.mm-split > div { min-width:0; padding:12px 16px; overflow-wrap:anywhere; }
.mm-split > div + div { border-inline-start:var(--hair) solid var(--sep); }
.mm-split strong { display:block; margin-top:3px; font-size:var(--fs-title3); }
.mm-section { margin:18px 0 8px; padding:0 3px; }
.mm-block { background:var(--surface); border-radius:var(--r-card); overflow:hidden; }
.mm-row { display:flex; gap:10px; width:100%; align-items:center; min-height:59px; padding:10px 12px; text-align:start; }
.mm-row + .mm-row { border-top:var(--hair) solid var(--sep-op); }
.mm-tx-item + .mm-tx-item { border-top:var(--hair) solid var(--sep-op); }
.mm-label-filter { display:flex; align-items:center; gap:8px; }
.mm-label-filter .mm-picker { flex:1; min-width:0; }
.mm-label-chips { display:flex; flex-wrap:wrap; justify-content:flex-end; gap:4px 5px; width:fit-content; max-width:100%; margin-inline-start:auto; }
.mm-label-chip { min-width:24px; max-width:100%; min-height:24px; border-radius:999px; padding:2px 7px; background:var(--acc-soft); color:var(--acc-ink); font-size:var(--fs-caption); line-height:var(--lh-small); text-align:start; overflow-wrap:anywhere; }
.mm-label-chip:active { background:var(--acc-line); }
.mm-read-note { white-space:pre-wrap; overflow-wrap:anywhere; }
button.mm-row:active { background:var(--surface-2); }
.mm-row .mm-amount { margin-inline-start:auto; font-size:var(--fs-subhead); font-weight:600; max-width:44%; text-align:end; overflow-wrap:anywhere; }
.mm-row .icn.mm-chev { color:var(--label-2); }
.mm-row-art { position:relative; flex:none; }
.mm-row-receipt { position:absolute; right:-3px; bottom:-3px; box-sizing:content-box; padding:2px; border-radius:4px; background:var(--surface); color:var(--acc-ink); font-size:11px; }
.mm-chart-preview { min-height:1.45em; margin-top:12px; }
.mm-bars { height:104px; display:flex; align-items:stretch; margin:5px 0 7px; background:repeating-linear-gradient(to top,var(--sep-op) 0 1px,transparent 1px 33.333%); }
.mm-chart-bar { flex:1; position:relative; min-width:0; display:flex; align-items:end; padding:4px 3px 0; border-radius:4px; }
.mm-chart-bar i { width:100%; min-height:2px; border-radius:4px 4px 2px 2px; background:var(--acc); opacity:.58; pointer-events:none; }
.mm-chart-bar:nth-child(even) i { opacity:.76; }
.mm-chart-bar:is(:focus-visible,[aria-pressed=true]) { background:var(--acc-soft); }
.mm-chart-bar:is(:focus-visible,[aria-pressed=true]) i { opacity:1; }
@media (hover:hover) { .mm-chart-bar:hover { background:var(--acc-soft); } .mm-chart-bar:hover i { opacity:1; } }
.mm-plot-caption { display:flex; justify-content:space-between; gap:8px; }
.mm-analytics-head { margin-bottom:13px; }
.mm-analytics-head h2 { font-size:var(--fs-title3); }
.mm-analytics-head .mm-hint { margin-top:3px; }
.mm-report-label-list, .mm-report-label-more, .mm-label-report > p { margin-top:10px; }
.mm-report-label { display:flex; gap:9px; align-items:center; width:100%; min-height:56px; padding:8px 3px; border-bottom:var(--hair) solid var(--sep); text-align:start; }
.mm-report-label:active { background:var(--surface-2); }
.mm-report-label .mm-amount { max-width:42%; overflow-wrap:anywhere; text-align:end; font-size:var(--fs-subhead); font-weight:600; }
.mm-report-label .mm-chev { color:var(--label-2); }
.mm-report-label-bar { display:block; height:4px; background:var(--surface-3); border-radius:4px; margin-top:5px; overflow:hidden; }
.mm-report-label-bar i { display:block; height:100%; background:var(--purple); border-radius:inherit; }
.mm-report-label-more summary { padding:8px 3px; color:var(--acc-ink); cursor:pointer; font-size:var(--fs-subhead); }
.mm-report-figures { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; }
.mm-report-figure { padding:11px 10px; border-radius:12px; background:var(--surface-2); overflow-wrap:anywhere; }
.mm-report-figure strong { display:block; margin-top:5px; font-size:var(--fs-title3); }
.mm-compare-row { display:flex; min-height:51px; align-items:center; gap:9px; padding:7px 0; }
.mm-compare-row + .mm-compare-row { border-top:var(--hair) solid var(--sep); }
.mm-compare-values { min-width:0; max-width:55%; text-align:end; overflow-wrap:anywhere; }
.mm-flow-key { display:flex; flex-wrap:wrap; gap:8px 14px; color:var(--label-2); font-size:var(--fs-footnote); }
.mm-flow-key span { display:flex; gap:6px; align-items:center; }
.mm-flow-key i, .mm-flow-bar.income i { background:var(--green); }
.mm-flow-key i { width:8px; height:8px; border-radius:50%; }
.mm-flow-key span:nth-child(2) i, .mm-flow-bar.expense i { background:var(--orange); }
.mm-flow { gap:3px; height:120px; }
.mm-flow-pair { display:flex; flex:1; min-width:0; }
.mm-flow-bar { padding-inline:1px; }
.mm-heat-grid { display:grid; grid-template-columns:repeat(7,minmax(0,1fr)); gap:4px; }
.mm-heat-grid[aria-hidden] { margin-bottom:4px; color:var(--label-2); font-size:var(--fs-footnote); text-align:center; }
.mm-heat-day { display:grid; place-items:center; min-height:34px; border-radius:8px; font-size:var(--fs-footnote); font-variant-numeric:tabular-nums; background:var(--surface-2); background:color-mix(in srgb,var(--acc) var(--heat),var(--surface-2)); }
.mm-heat-day.high { color:var(--on-acc); font-weight:700; }
.mm-heat-day:is(:focus-visible,[aria-pressed=true]) { outline:2px solid var(--acc-ink); outline-offset:-2px; }
.mm-trend-plot { position:relative; height:132px; margin:5px 0 7px; background:repeating-linear-gradient(to top,var(--sep-op) 0 1px,transparent 1px 33.333%); }
.mm-trend-plot canvas { display:block; width:100%; height:100%; color:var(--acc-ink); }
.mm-trend-targets { display:grid; grid-auto-flow:column; grid-auto-columns:1fr; position:absolute; inset:0; }
.mm-trend-targets button { min-width:0; border-radius:5px; }
.mm-trend-targets button:is(:hover,:focus-visible) { background:var(--acc-soft); }
.mm-form .mm-panel-options { display:grid; }
.mm-form .mm-panel-option { position:relative; display:flex; align-items:center; min-height:54px; gap:10px; padding:6px 0; color:var(--label); font-size:var(--fs-subhead); cursor:pointer; }
.mm-panel-option + .mm-panel-option { border-top:var(--hair) solid var(--sep); }
.mm-panel-option input { position:absolute; opacity:0; }
.mm-panel-switch { flex:none; position:relative; width:40px; height:24px; border-radius:30px; background:var(--surface-3); }
.mm-panel-switch::after { content:""; position:absolute; inset:3px auto auto 3px; width:18px; height:18px; border-radius:50%; background:var(--label-2); }
.mm-panel-option input:checked + .mm-panel-switch { background:var(--acc); }
.mm-panel-option input:checked + .mm-panel-switch::after { inset-inline-start:19px; background:var(--on-acc); }
.mm-panel-option input:focus-visible + .mm-panel-switch { outline:2px solid var(--acc-ink); outline-offset:3px; }
.mm-settings-search { display:flex; align-items:center; gap:8px; padding-inline:12px; border-radius:var(--r-card); background:var(--surface-2); color:var(--label-2); }
.mm-settings-search .field { min-width:0; flex:1; padding-inline:0; background:transparent; }
.mm-profile-card { display:flex; align-items:center; gap:12px; width:100%; min-height:76px; margin:12px 0 16px; padding:12px; text-align:start; cursor:pointer; }
.mm-profile-card:is(:hover,:active) { background:var(--surface-2); }
.mm-profile-avatar { display:grid; place-items:center; flex:0 0 50px; height:50px; border-radius:50%; color:var(--acc-ink); background:var(--acc-soft); font-weight:700; }
.mm-profile-copy { display:grid; flex:1; min-width:0; gap:3px; }
.mm-profile-copy > * { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.mm-filter { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
.mm-filter .mm-picker { flex:1; min-width:135px; }
.mm-filter .mm-picker-trigger { background:var(--surface-2); }
.mm-date-controls { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; margin-top:10px; }
.mm-date-controls label { display:grid; gap:5px; min-width:0; font-size:var(--fs-footnote); color:var(--label-2); }
.mm-selection { margin:8px 0; }
.mm-select-circle { display:grid; place-items:center; flex:none; width:21px; height:21px; color:var(--acc-ink); }
.mm-select-circle:empty { border:1.5px solid var(--label-3); border-radius:50%; }
.mm-select-circle .icn { font-size:21px; }
.mm-empty { padding:17px 15px; color:var(--label-2); font-size:var(--fs-subhead); }
.mm-pbar { margin-top:10px; }
.mm-pbar i { background:var(--acc); }
.mm-pbar.over i { background:var(--orange); }
.mm-hint.mm-budget-caption { display:flex; flex-wrap:wrap; justify-content:space-between; gap:4px 12px; margin-top:6px; }
.mm-donut { display:grid; place-items:center; width:120px; aspect-ratio:1; flex:none; border-radius:50%; }
.mm-donut-core { width:82px; height:82px; border-radius:50%; display:grid; place-content:center; text-align:center; background:var(--surface); }
.mm-stats { display:flex; align-items:center; gap:16px; }
.mm-stat-line { display:flex; align-items:center; gap:6px; justify-content:space-between; font-size:var(--fs-subhead); }
.mm-stat-line + .mm-stat-line { margin-top:8px; }
button.mm-stat-line { width:100%; min-height:26px; padding:2px 4px; border-radius:5px; text-align:start; }
button.mm-stat-line:active { background:var(--surface-2); }
.mm-chart-details > .btn, .mm-chart-details > .mm-empty { margin-top:12px; }
.mm-chart-details .card { margin-bottom:0; }
.mm-sort-list { overflow:visible; }
.mm-sort-row { display:flex; position:relative; align-items:center; gap:9px; min-height:54px; padding:8px 10px; background:var(--surface); transition:transform var(--fast) var(--ease); }
.mm-sort-row + .mm-sort-row { border-top:var(--hair) solid var(--sep); }
.mm-sort-row:first-child { border-radius:var(--r-card) var(--r-card) 0 0; }
.mm-sort-row:last-child { border-radius:0 0 var(--r-card) var(--r-card); }
.mm-sort-row.mm-sort-dragging { z-index:2; transition:none; background:var(--surface-2); box-shadow:0 6px 14px #0005; }
.mm-sort-controls { display:flex; align-items:center; gap:5px; flex:none; }
.mm-sort-controls .iconbtn { width:30px; height:34px; background:var(--surface-2); }
.mm-sort-controls .iconbtn::before { inset:-4px -2px; }
.mm-sort-handle { cursor:grab; touch-action:none; }
.mm-stat-dot { width:8px; height:8px; flex:none; border-radius:50%; }
.mm-form { display:grid; gap:13px; }
.mm-form label, .mm-field-group { display:grid; align-content:start; gap:5px; min-width:0; color:var(--label-2); font-size:var(--fs-footnote); }
.mm-form .field { box-sizing:border-box; width:100%; min-width:0; min-height:44px; max-width:100%; }
.mm-date, .mm-entry-pair { --mm-control-height:48px; }
.mm-date { position:relative; display:flex; align-items:center; gap:7px; overflow:hidden; min-width:0; width:100%; height:var(--mm-control-height); padding:0 11px; border-radius:var(--r); background:var(--surface); color:var(--label); font-size:var(--fs-callout); }
.card .mm-date { background:var(--surface-2); }
.mm-date .icn { flex:none; color:var(--acc-ink); }
.mm-date-output { min-width:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.mm-date:focus-within { box-shadow:inset 0 0 0 2px var(--acc); }
.mm-date input { position:absolute; inset:0; width:100%; max-width:100%; min-width:0; height:100%; min-height:0; margin:0; padding:0; border:0; opacity:0; font-size:16px; color-scheme:inherit; cursor:pointer; }
.mm-date input::-webkit-calendar-picker-indicator { position:absolute; inset:0; width:100%; height:100%; margin:0; padding:0; cursor:pointer; }
.mm-entry-pair .field { height:var(--mm-control-height); min-height:var(--mm-control-height); }
.mm-type-choices { display:grid; grid-auto-flow:column; grid-auto-columns:minmax(0,1fr); gap:3px; border:0; min-width:0; }
.mm-type-choices legend { padding:0; margin-bottom:5px; color:var(--label-2); font-size:var(--fs-footnote); }
.mm-type-choices label { position:relative; display:block; min-width:0; }
.mm-type-choices input { position:absolute; inset:0; opacity:0; width:100%; height:100%; }
.mm-type-choices label > span { display:flex; align-items:center; justify-content:center; gap:4px; min-height:46px; border-radius:var(--r); background:var(--surface); color:var(--label-2); font-size:var(--fs-footnote); font-weight:600; cursor:pointer; }
.mm-type-choices .icn { font-size:16px; }
.mm-type-choices input:checked + span { background:color-mix(in srgb,var(--mm-color,var(--acc)) 17%,var(--surface)); color:var(--mm-ink,var(--acc-ink)); box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--mm-color,var(--acc)) 42%,transparent); }
.mm-type-choices input:focus-visible + span { outline:2px solid var(--acc); outline-offset:-2px; }
.mm-picker { display:block; min-width:0; }
.mm-picker-trigger.field { display:flex; align-items:center; gap:9px; min-height:48px; min-width:0; padding:7px 12px; color:var(--label); text-align:start; }
.mm-picker-trigger[disabled] { opacity:.5; cursor:default; }
.mm-picker-trigger .mm-mini { width:26px; height:26px; }
.mm-picker-value { flex:1; min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.mm-picker-chevron { flex:none; color:var(--label-2); }
.pressure-history-filters .mm-picker-trigger { background:var(--surface-2); border:1px solid var(--sep); cursor:pointer; }
.pressure-history-filters .mm-picker-chevron { font-size:18px; }
@media (hover:hover) {
  .pressure-history-filters .mm-picker-trigger:hover { background:var(--surface-3); }
}
.mm-picker-swatch { display:block; flex:none; width:19px; height:19px; border-radius:50%; background:var(--mm-color,var(--acc)); }
.mm-accent-swatch[data-color="brand"] { --mm-color:var(--lime-accent); }
.mm-accent-swatch[data-color="sky"] { --mm-color:var(--sky-accent); }
.mm-picker-sheet .lrow.mm-picker-option { min-height:49px; width:100%; text-align:start; }
.mm-picker-sheet .lrow-m { min-width:0; overflow-wrap:anywhere; }
.mm-picker-sheet .lrow[aria-pressed=true] { background:color-mix(in srgb,var(--acc) 10%,var(--surface)); }
.mm-picker-sheet .picker-search { padding-bottom:9px; }
.mm-picker-sheet .picker-search input { font-size:1rem; }
.mm-picker-footer { position:sticky; bottom:0; padding-top:10px; background:var(--bg-el); }
.mm-picker-footer .btn { width:100%; }
.mm-receipt-picker { position:relative; display:flex; align-items:center; min-height:58px; gap:10px; padding:8px 10px; border-radius:var(--r); background:var(--surface); overflow:hidden; color:var(--label); cursor:pointer; }
.mm-receipt-picker strong { display:block; font-size:var(--fs-subhead); font-weight:500; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.mm-receipt-picker input { position:absolute; inset:0; width:100%; height:100%; opacity:0; cursor:pointer; }
.mm-receipt-picker:focus-within { box-shadow:inset 0 0 0 2px var(--acc); }
.mm-receipt-preview { width:34px; height:34px; flex:none; border-radius:8px; object-fit:cover; background:var(--surface-2); }
.mm-form textarea { resize:vertical; }
.mm-form input[type="checkbox"] { width:19px; height:19px; accent-color:var(--acc); }
.mm-form details { padding:7px 10px; background:var(--surface-2); border-radius:var(--r); }
.mm-form summary { cursor:pointer; padding:5px 0; }
.mm-form label.mm-check { display:flex; align-items:center; gap:8px; min-height:35px; }
.mm-form .mm-error:not(:empty) { color:var(--red-ink,var(--red)); font-size:var(--fs-subhead); }
.mm-form .mm-error:empty { display:none; }
.mm-form .mm-error a { color:inherit; text-decoration:underline; }
.mm-storage-path { display:block; padding:12px; border-radius:var(--r); background:var(--surface); overflow-wrap:anywhere; user-select:text; }
.mm-grid2 { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
.mm-form .mm-actions > .btn { flex:1; }
dialog.mm-sheet { position:fixed; inset:auto 0 0; margin:0 auto; width:100%; max-width:560px; max-height:min(90dvh,calc(100dvh - var(--sat) - 8px)); border:none; color:var(--label); padding-inline:var(--pad); }
dialog.mm-sheet:not(.mm-sheet-scrolled) { touch-action:pan-x pan-down pinch-zoom; }
dialog.mm-sheet::backdrop { background:rgba(0,0,0,.5); backdrop-filter:blur(2px); }
html:has(dialog[open]) { overflow:hidden; }
dialog.mm-sheet { padding-top:0; overscroll-behavior-y:none; }
.mm-sheet-handle { position:sticky; top:0; z-index:2; padding:8px 0; touch-action:none; cursor:grab; background:inherit; }
.mm-sheet-handle .grab { margin:0 auto; }
.mm-sheet-head { display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:13px; }
.mm-sheet-head h3 { margin:0; }
.mm-sheet-head h3:focus { outline:none; }
.mm-receipt { display:block; max-width:100%; max-height:320px; border-radius:var(--r); margin-top:7px; }
.mm-receipt + .mm-check { margin-top:8px; }
.mm-login { padding-top:clamp(22px,7vh,76px); }
.mm-login-top { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; }
.login-language { position:relative; flex:none; z-index:8; }
.login-language-trigger { display:flex; align-items:center; justify-content:center; gap:5px; min-height:44px; padding:0 10px; border-radius:24px; background:var(--surface); color:var(--label); cursor:pointer; list-style:none; font-size:var(--fs-footnote); font-weight:600; }
.login-language-trigger svg { width:20px; height:20px; flex:none; }
.login-language-trigger[aria-expanded="true"] { background:var(--surface-2); color:var(--acc-ink); }
.login-language-trigger:focus-visible, .login-language-options :is(a,button):focus-visible { outline:2px solid var(--acc); outline-offset:2px; }
.login-language-options { position:absolute; inset-inline-end:0; top:calc(100% + 7px); display:grid; width:176px; padding:5px; background:var(--surface-2); border-radius:var(--r-card); box-shadow:0 8px 26px rgb(0 0 0 / 28%), 0 0 0 1px color-mix(in srgb,var(--label) 10%,transparent); }
.login-language-options[hidden] { display:none!important; }
.login-language-trigger, .login-language-options :is(a,button) { touch-action:manipulation; cursor:pointer; }
.login-language-options :is(a,button) { display:flex; align-items:center; justify-content:space-between; gap:12px; min-height:44px; padding:8px 12px; border-radius:var(--r-sm); color:var(--label); background:transparent; font:inherit; font-size:var(--fs-subhead); text-align:start; text-decoration:none; }
.login-language-options :is(a,button):hover { background:var(--surface); }
.login-language-options [aria-current="true"] { color:var(--acc-ink); background:var(--acc-soft); }
.login-language-options [aria-current="true"]::after { content:""; display:block; width:6px; height:11px; border:solid currentColor; border-width:0 2px 2px 0; transform:rotate(45deg); margin-inline-end:2px; }
.mm-login-emblem {
  position:relative; display:grid; place-items:center; width:108px; height:91px;
  margin-bottom:12px; color:var(--acc-ink);
}
.mm-login-emblem > span {
  display:grid; place-items:center; width:76px; height:76px; border-radius:24px;
  border:1px solid var(--acc-line); background:linear-gradient(135deg,var(--acc-soft),var(--surface));
  box-shadow:0 7px 35px var(--acc-soft); transform:rotate(-8deg);
}
.mm-login-emblem > span > .icn { width:37px; height:37px; }
.mm-login-emblem > .icn { position:absolute; inset-inline-end:3px; inset-block-start:4px; transform:rotate(12deg); }
.mm-login-emblem > .icn:last-child {
  inset-inline-end:4px; inset-block:auto 3px; width:17px; height:17px; color:var(--red-ink,var(--red));
}
.mm-login .mm-form label:not(.mm-check) { gap:7px; }
.mm-login input.field {
  min-height:47px; border:1px solid transparent; border-radius:var(--r);
  padding:10px 12px; background:var(--surface-2); color:var(--label);
  font-size:1rem; letter-spacing:normal;
}
.mm-login input.field:focus { box-shadow:none; }
.mm-login input.field:focus-visible { outline:2px solid var(--acc); outline-offset:3px; }
.mm-login .btn { margin-top:4px; }
.app-install-banner { margin-top:12px; padding:12px; }
.app-install-content { display:grid; grid-template-columns:46px minmax(0,1fr) auto; align-items:center; gap:10px; }
.app-install-content img { display:block; border-radius:12px; }
.app-install-copy { min-width:0; }
.card .app-install-copy h2 { margin:0; color:var(--label); font-size:var(--fs-body); font-weight:600; line-height:1.25; overflow-wrap:anywhere; }
.app-install-copy .mm-hint { margin:3px 0 0; line-height:1.35; }
.mm-login .app-install-action { margin-top:0; }
.btn.app-install-action { width:auto; min-height:44px; padding:8px 10px; gap:5px; white-space:nowrap; font-size:var(--fs-subhead); border-radius:var(--r-sm); }
.app-install-action .icn { width:17px; height:17px; flex:none; }
@media(max-width:400px) {
  .app-install-content { grid-template-columns:46px minmax(0,1fr); }
  .btn.app-install-action { grid-column:1/-1; width:100%; }
}
@media(display-mode:standalone) { .app-install-banner { display:none!important; } }
.mm-install { display:grid; gap:13px; }
.mm-install-icon { flex:none; border-radius:12px; }
.mm-install-steps { padding:12px 14px; border-radius:var(--r-card); background:var(--surface); }
.mm-install-steps h4 { font-size:var(--fs-body); margin-bottom:8px; }
.mm-install-steps ol { padding-inline-start:1.35rem; }
.mm-install-steps li { padding-inline-start:3px; margin-block:7px; color:var(--label-2); font-size:var(--fs-subhead); }
.mm-install-steps li:last-child { margin-bottom:0; }
.mm-source { display:block; margin:16px 3px 4px; color:var(--label-2); font-size:var(--fs-footnote); width:fit-content; }
.mm-app-switch { display:inline-flex; min-height:44px; margin-top:12px; }
.mm-release { margin:16px 3px 4px; color:var(--label-2); font-size:var(--fs-footnote); }
.mm-release a { color:inherit; text-decoration:underline; text-underline-offset:3px; }
.mm-release + .mm-source { margin-top:6px; }
.mm-source a { color:inherit; text-decoration:underline; text-underline-offset:.18em; }
#mm-pull-status { position:fixed; z-index:69; inset:calc(var(--sat) + 10px) 12px auto; width:fit-content; max-width:calc(100% - 24px);
  margin-inline:auto; padding:8px 14px; border:var(--hair) solid var(--sep); border-radius:999px; background:var(--surface-2);
  color:var(--label); font-size:var(--fs-footnote); text-align:center; box-shadow:0 4px 16px #0005; pointer-events:none; }
#mm-toast { position:fixed; z-index:70; bottom:calc(95px + var(--sab)); inset-inline:16px; width:fit-content; max-width:min(500px,calc(100% - 32px)); margin:auto; padding:11px 15px; border-radius:var(--r); background:var(--surface-raised); color:var(--label); box-shadow:0 3px 20px #0006; }
#app.mm-tab-swiping .mm-page { translate:var(--tab-swipe-offset) 0; animation:none; }
@media (prefers-reduced-motion:reduce) { #app.mm-tab-swiping .mm-page { translate:none; } }
@media (min-width:620px) { :root { --pad:20px; } #app { padding-top:calc(20px + var(--sat)); } }
@media (max-width:375px) { .mm-donut{width:93px} .mm-donut-core{width:66px;height:66px} .mm-stats{gap:10px} }
@media (max-width:355px) { .mm-snapshot{gap:8px} .mm-snapshot-art .mm-mini + .mm-mini{display:none} .mm-balance-head .mm-wallet-art{width:58px} .mm-wallet-art .mm-mini{right:16px} .mm-date{padding-inline:8px;gap:4px} }
@media (max-width:319px) { .mm-date > .icn{display:none} }
@media (prefers-reduced-motion:reduce) { .mm-sheet { animation:none; } }

/* Дневник давления: содержание карточек и интерактивный график. */
.pressure-space{margin-top:12px}
.pressure-periods{margin-block:14px 16px}
.pressure-periods .seg button{min-height:44px;padding-inline:2px;font-size:var(--fs-footnote);white-space:nowrap}
.pressure-journal-item{position:relative;display:grid;grid-template-columns:auto minmax(0,1fr);align-items:start;gap:10px;min-height:52px;padding:8px 12px}
.pressure-journal-item:has(.pressure-journal-record:active){background:var(--surface-2)}
.pressure-journal-record{display:flex;align-items:baseline;justify-content:space-between;gap:8px;width:100%;text-align:start;overflow-wrap:anywhere}
.pressure-journal-record::after{content:'';position:absolute;inset:0}
.pressure-journal-record:focus-visible{outline:none}
.pressure-journal-record:focus-visible::after{outline:2px solid var(--acc);outline-offset:-2px}
.pressure-journal-next{flex:none;color:var(--label-2)}
.pressure-journal-meta{display:flex;flex-wrap:wrap;align-items:center;gap:3px 8px;margin-block-start:2px}
.pressure-journal-meta .mm-meta{margin:0}
.pressure-journal-meta .mm-label-chips{margin:0;justify-content:flex-start}
.pressure-journal-meta .mm-label-chip{position:relative;z-index:1}
.pressure-tag-suggestions,.pressure-selected-tags{margin:0;justify-content:flex-start}
.pressure-selected-tags .mm-label-chip{min-height:32px;max-width:100%;gap:6px;overflow-wrap:anywhere;background:var(--acc-soft);color:var(--acc-ink)}
.pressure-tag-suggestions .mm-label-chip{min-height:32px;background:var(--surface-2);color:var(--label)}
.pressure-tag-suggestions .mm-label-chip[aria-pressed=true]{background:var(--acc-soft);color:var(--acc-ink)}
.pressure-tag-limit:empty{display:none}
.pressure-recent-metrics{display:flex;flex:none;align-items:center;gap:7px;white-space:nowrap;font-size:var(--fs-footnote);font-variant-numeric:tabular-nums}
.pressure-recent-metric{display:inline-flex;align-items:center;gap:3px;font-weight:600}
.pressure-recent-metric .icn{font-size:.875rem}
.pressure-recent-pulse{color:var(--label-2)}
.pressure-medicine{display:flex;align-items:center;gap:4px;padding-inline-end:8px}
.pressure-medicine+.pressure-medicine{border-top:var(--hair) solid var(--sep-op)}
.pressure-medicine .mm-row{flex:1;min-width:0}
.pressure-medicine>.btn{flex:none;min-height:44px}
.pressure-dose-plan .pressure-plan-group{margin-top:12px}
.pressure-dose-plan .pressure-plan-group h3{margin:0 0 5px;color:var(--label-2);font-size:var(--fs-footnote)}
.pressure-dose-plan .mm-block{background:var(--surface-2)}
.pressure-dose-plan .mm-row .mm-grow{overflow-wrap:anywhere}
@media(max-width:350px){
  .pressure-dose-plan .mm-row{padding-inline:7px;gap:6px}
  .pressure-dose-plan .pressure-medicine>.btn{padding-inline:9px}
}
.pressure-reminder-card { margin:0; padding:10px 12px; }
.pressure-reminder-card .mm-card-title { margin:2px 0 4px; }
.pressure-reminder-card .mm-hint { margin-top:6px; }
.mm-form .pressure-reminder-row {
  display:grid; grid-template-columns:minmax(0,1fr) clamp(6.75rem,34%,7.5rem); align-items:center;
  gap:8px; padding-block:5px; color:var(--label); font-size:var(--fs-subhead);
}
.pressure-reminder-row + .pressure-reminder-row { border-top:var(--hair) solid var(--sep); }
.pressure-reminder-card label.mm-check { min-height:44px; color:var(--label); font-size:var(--fs-subhead); }
.pressure-reminder-card .mm-check input { flex:none; }
.pressure-reminder-card .pressure-reminder-control {
  display:flex; align-items:center; gap:4px; min-width:0; padding-inline:9px; border-radius:var(--r);
  background:var(--surface-2); color:var(--label-2); font-size:var(--fs-footnote);
}
.pressure-reminder-control:focus-within { box-shadow:inset 0 0 0 2px var(--acc); }
.pressure-reminder-control .field {
  flex:1; width:0; height:44px; padding:0; background:transparent; border-radius:0;
  font-size:1rem; font-variant-numeric:tabular-nums; box-shadow:none;
}
.pressure-reminder-control input[type=time] { appearance:none; }
.pressure-reminder-control input[type=time]::-webkit-date-and-time-value { text-align:start; }
.pressure-reminder-control input[type=number] { appearance:textfield; text-align:end; }
.pressure-reminder-control input[type=number]::-webkit-inner-spin-button { appearance:none; }
.pressure-reminder{position:fixed;z-index:68;inset:auto 12px calc(88px + var(--sab)) 12px;max-width:530px;margin-inline:auto;border:var(--hair) solid var(--acc-line);background:var(--surface-raised);box-shadow:0 6px 25px #0005}
.pressure-reminder .mm-actions{margin-top:8px;flex-wrap:wrap}
html:has(dialog[open]) .pressure-reminder{display:none}
body:has(#mm-toast:not([hidden])) .pressure-reminder{transform:translateY(-64px)}
.pressure-trend{display:block;width:100%;margin:12px 0 6px;overflow:visible}
.pressure-point{cursor:pointer;outline:none}
.pressure-point:is(:hover,:focus-visible){stroke:var(--acc);stroke-width:2px}
.pressure-trend text{fill:var(--label-2);font-size:11px}
.pressure-trend .pressure-guide-label{fill:var(--guide)}
.pressure-note-point{stroke:var(--label-2);stroke-width:1;stroke-dasharray:2 2}
.pressure-chart-legend{display:flex;gap:6px 12px;flex-wrap:wrap;font-size:var(--fs-footnote);color:var(--label-2);margin-top:8px}
.pressure-chart-legend i{display:inline-block;width:8px;height:8px;border-radius:50%;margin-inline-end:5px;background:var(--series)}
.pressure-chart-legend .pressure-guide-key{width:14px;height:0;border-top:2px dashed var(--series);border-radius:0;vertical-align:middle}
.pressure-usage-bars{display:grid;grid-auto-flow:column;grid-auto-columns:minmax(29px,1fr);gap:4px;overflow-x:auto;margin-top:8px;padding:3px}
.pressure-usage-bars button{display:flex;align-items:flex-end;justify-content:center;height:98px;padding:3px;border:0;border-radius:6px;background:var(--surface-2);color:var(--acc);cursor:pointer}
.pressure-usage-bars button[disabled]{opacity:.48;cursor:default}
.pressure-usage-bar{height:var(--bar-height);max-width:38px;min-height:4px;width:78%;border-radius:5px 5px 2px 2px;background:currentColor}
.pressure-usage-bars button[disabled] .pressure-usage-bar{height:2px;min-height:0;background:var(--label-3)}
.pressure-usage-axis{display:flex;justify-content:space-between;gap:8px;font-size:var(--fs-footnote);color:var(--label-2);margin-top:5px}
.pressure-routine-day{margin-top:12px;padding:12px;border-radius:var(--r);background:var(--surface-2)}
.pressure-routine-day h3{margin:0;font-size:var(--fs-subhead)}
.pressure-routine-day .iconbtn{flex:none}
.pressure-routine-day .iconbtn:disabled{opacity:.35}
.pressure-routine-day>.btn{margin-top:8px}
.pressure-routine-info{margin-top:12px;color:var(--label-2);font-size:var(--fs-footnote)}
.pressure-routine-info summary{min-height:44px;align-content:center;cursor:pointer}
.pressure-stat-calendar{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:4px;text-align:center;margin-block:10px}
.pressure-calendar-day{display:grid;place-content:center;justify-items:center;gap:5px;min-height:44px;padding:3px 0;border-radius:var(--r);background:var(--surface-2);color:var(--label);font-size:var(--fs-footnote);font-variant-numeric:tabular-nums}
.pressure-calendar-day:is(:hover,:focus-visible){background:var(--surface-raised)}
.pressure-calendar-dots{display:flex;gap:2px}
.pressure-calendar-dots i{width:3px;height:3px;border-radius:50%;background:var(--sep)}
.pressure-calendar-dots .on[data-kind="morning"]{background:var(--acc)}
.pressure-calendar-dots .on[data-kind="evening"]{background:var(--blue)}
.pressure-calendar-dots .on[data-kind="other"]{background:var(--orange)}
.pressure-calendar-dots .on[data-kind="doses"]{background:var(--purple)}
.pressure-pair-details{margin-top:12px}
.pressure-pair-details summary{cursor:pointer;min-height:44px;align-content:center}
.pressure-stat-values strong,.pressure-pair-values strong{display:block}
.pressure-dose-coverage{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,215px),1fr));gap:8px;margin-top:12px}
.pressure-dose-coverage > div{padding:10px 12px;border-radius:var(--r);background:var(--surface-2);overflow-wrap:anywhere}
.pressure-dose-coverage strong,.pressure-dose-coverage .mm-hint{display:block}
.pressure-dose-coverage .mm-hint{margin-top:3px}
.pressure-compare{padding:10px 0;border-bottom:var(--hair) solid var(--sep);overflow-wrap:anywhere}
.pressure-compare:last-child{border:0;padding-bottom:0}
.pressure-link{width:100%;text-align:start;min-height:44px}
.mm-entry-pair input[type=time]{appearance:none;display:block;padding-inline:10px}
.mm-entry-pair input[type=time]::-webkit-date-and-time-value{text-align:left}
#mm-toast .btn{margin-inline-start:5px}
PRESSURE_APP_CSS;
}
?>
<link rel="stylesheet" href="?app-style=1&amp;v=<?= substr(pressureBuild(), 0, 12) ?>">
</head>
<body class="no-tabbar">
<main id="app"><div class="page"><header class="hdr"><div><h1><?= pressureHtml('Дневник давления') ?></h1><p class="sub" role="status"><?= pressureHtml('Загрузка…') ?></p></div></header></div></main>
<nav id="tabbar" aria-label="<?= pressureHtml('Основная навигация') ?>" hidden></nav>
<dialog class="sheet mm-sheet" id="mm-dialog" aria-labelledby="mm-dialog-title" closedby="closerequest"></dialog>
<dialog class="sheet mm-sheet mm-picker-sheet kb-lift" id="mm-picker-dialog" aria-labelledby="mm-picker-title" closedby="closerequest"></dialog>
<div id="mm-pull-status" aria-hidden="true" hidden></div>
<aside id="pressure-reminder" class="card pressure-reminder" aria-label="<?= pressureHtml('Напоминание о замере') ?>" hidden></aside>
<div id="mm-toast" role="status" hidden></div>
<script type="module">
/* openGym: page-motion.js, sheet-dismiss.js, keyboard insets adapted for browsers, and selected icon paths. */
/* How a page arrives, like Settings on the iPhone: going one level deeper (a settings page from
   Settings) slides it in from the right, going back up slides the parent in from the left, and
   everything else (tabs, a fresh load) keeps the soft fade. Read at mount, from the path it
   replaces. */
function pageMotion(from, to, navType) {
  // The tabs are the top level: Home is '/', not the parent of every other tab.
  if (!from || from === to || from === '/' || to === '/') return 'fade'
  const deeper = to.startsWith(from.endsWith('/') ? from : from + '/')
  const upper = from.startsWith(to.endsWith('/') ? to : to + '/')
  if (deeper && navType !== 'POP') return 'push'
  if (upper && navType === 'POP') return 'pop'
  return 'fade'
}
// When a pulled-down bottom sheet closes (components/Modals.jsx), as a pure rule with its tests.
//
// The exercise sheets hold long how-tos, and a pull that was meant to scroll them back up closed
// the sheet instead (#897): 90 px, or a 30 px flick, was enough. Now the release is judged the
// way iOS judges its own sheets: by where the gesture is going, not where the finger let go.
// The release velocity is projected forward (Apple's deceleration projection, the same one a
// scroll view uses), and the sheet closes only when that landing point is past a good part of
// its own height, after a pull that really travelled, moving down at the moment of release.
// Anything else springs back.

// Apple's projection from the Designing Fluid Interfaces sample: px/ms in, px out.
const projectPx = (vyPxPerMs, rate = 0.998) => vyPxPerMs * rate / (1 - rate)

// The least the finger has to travel before a release can close the sheet at all.
const MIN_PULL = 48
// How far the projection has to land: a share of the sheet, with a floor for small sheets.
const landingFor = height => Math.max(160, 0.4 * (Number(height) > 0 ? height : 0))

/**
 * Whether a pull released `delta` px below where it started, moving `vy` px/ms (positive is down),
 * closes a sheet `height` px tall.
 */
function dismissesOnRelease({ delta, vy, height }) {
  if (!(delta >= MIN_PULL)) return false
  // Moving back up at release is a change of mind, however far it went.
  if (vy < 0) return false
  // A slow, long pull lands where it was let go; a flick lands further on.
  return delta + projectPx(Math.min(vy, 4)) >= landingFor(height)
}

/**
 * Whether anything between the touched element and the sheet is scrolled away from its top:
 * then the pull belongs to that scroll, and the sheet stays where it is.
 */
function scrolledAboveTop(target, sheet, tolerance = 0) {
  for (let el = target; el && el !== sheet?.parentNode; el = el.parentNode) {
    if (el.nodeType === 1 && el.scrollTop > tolerance) return true
    if (el === sheet) break
  }
  return false
}
/* How far the keyboard reaches up the layout viewport, and the height left above it. */
function sheetKeyboardInsets(win) {
  const viewport = win.visualViewport
  const native = 0
  const vh = Math.max(0, viewport?.height || win.innerHeight)
  const visualBottom = (viewport?.offsetTop || 0) + vh
  const bottomInset = Math.max(0, win.innerHeight - visualBottom, native)
  const visualHeight = Math.max(0, Math.min(vh, win.innerHeight - native))
  return { bottomInset, visualHeight }
}

const upstreamIcons = {
  "house": "<path d=\"M3.5 10.7 12 3.8l8.5 6.9M5.9 9.4V19a1.4 1.4 0 0 0 1.4 1.4h9.4A1.4 1.4 0 0 0 18.1 19V9.4\" />",
  "calendar": "<rect x=\"3.4\" y=\"5.2\" width=\"17.2\" height=\"15.4\" rx=\"3.2\" /><path d=\"M8.2 3.4v3.4M15.8 3.4v3.4M3.4 10.2h17.2\" />",
  "chart": "<path d=\"M4.5 20.2V13M9.5 20.2V6.4M14.5 20.2v-5.1M19.5 20.2V9.6\" />",
  "magnifier": "<circle cx=\"11\" cy=\"11\" r=\"7\" /><path d=\"m20.5 20.5-4.4-4.4\" />",
  "gear": "<path d=\"M20.48 10.59 20.48 13.41 18.58 13.72 17.87 15.43 19 17 17 19 15.43 17.87 13.72 18.58 13.41 20.48 10.59 20.48 10.28 18.58 8.57 17.87 7 19 5 17 6.13 15.43 5.42 13.72 3.52 13.41 3.52 10.59 5.42 10.28 6.13 8.57 5 7 7 5 8.57 6.13 10.28 5.42 10.59 3.52 13.41 3.52 13.72 5.42 15.43 6.13 17 5 19 7 17.87 8.57 18.58 10.28Z\" /><circle cx=\"12\" cy=\"12\" r=\"3.1\" />",
  "clock": "<circle cx=\"12\" cy=\"12\" r=\"8.2\" /><path d=\"M12 7.4V12l3.1 1.9\" />",
  "target": "<circle cx=\"12\" cy=\"12\" r=\"8.2\" /><circle cx=\"12\" cy=\"12\" r=\"4.6\" /><circle cx=\"12\" cy=\"12\" r=\"1.1\" />",
  "shield": "<path d=\"M12 3.6 5 6.2v5.5c0 4 2.9 7.5 7 8.7 4.1-1.2 7-4.7 7-8.7V6.2Z\" />",
  "heart": "<path d=\"M12 20c-.4 0-.8-.1-1-.4l-6.2-6a4.6 4.6 0 0 1 0-6.6 4.4 4.4 0 0 1 6.2 0l1 1 1-1a4.4 4.4 0 0 1 6.2 0 4.6 4.6 0 0 1 0 6.6l-6.2 6c-.2.3-.6.4-1 .4Z\" />",
  "sparkles": "<path d=\"m8.4 3.8 1.1 2.9 2.9 1.1-2.9 1.1-1.1 2.9-1.1-2.9L4.4 7.8l2.9-1.1Z\" /><path d=\"m16.2 12.4.8 2.1 2.1.8-2.1.8-.8 2.1-.8-2.1-2.1-.8 2.1-.8Z\" />",
  "plus": "<path d=\"M12 5.2v13.6M5.2 12h13.6\" />",
  "checkCircle": "<circle cx=\"12\" cy=\"12\" r=\"8.2\" /><path d=\"m8.2 12.2 2.7 2.7 5.1-5.4\" />",
  "xmark": "<path d=\"M6.2 6.2 17.8 17.8M17.8 6.2 6.2 17.8\" />",
  "pencil": "<path d=\"M17.1 3.9a2.1 2.1 0 0 1 3 3l-9.9 9.9-4 1 1-4Z\" /><path d=\"m15.1 5.9 3 3\" />",
  "link": "<path d=\"M10.2 13.8a3.6 3.6 0 0 0 5.4.4l2.6-2.6a3.6 3.6 0 0 0-5.1-5.1l-1.5 1.5\" /><path d=\"M13.8 10.2a3.6 3.6 0 0 0-5.4-.4l-2.6 2.6a3.6 3.6 0 0 0 5.1 5.1l1.5-1.5\" />",
  "chevronRight": "<path d=\"m9.6 5.6 6.6 6.4-6.6 6.4\" />",
  "chevronLeft": "<path d=\"m14.4 5.6-6.6 6.4 6.6 6.4\" />",
  "chevronDown": "<path d=\"m5.6 9.4 6.4 6.2 6.4-6.2\" />",
  "chevronUp": "<path d=\"m5.6 14.6 6.4-6.2 6.4 6.2\" />",
  "list": "<path d=\"M8.4 6.6h11.2M8.4 12h11.2M8.4 17.4h11.2M4.6 6.6h.01M4.6 12h.01M4.6 17.4h.01\" />",
  "gift": "<rect x=\"4.4\" y=\"9.6\" width=\"15.2\" height=\"10.4\" rx=\"1.8\" /><path d=\"M3.8 9.6h16.4M12 9.6V20M12 9.6C10.9 6.8 7.6 5.4 6.8 7.3c-.6 1.6 1.9 2.3 5.2 2.3Zm0 0c1.1-2.8 4.4-4.2 5.2-2.3.6 1.6-1.9 2.3-5.2 2.3Z\" />",
  "moon": "<path d=\"M19.4 14.2A7.8 7.8 0 0 1 9.8 4.6a8.2 8.2 0 1 0 9.6 9.6Z\" />",
  "sun": "<circle cx=\"12\" cy=\"12\" r=\"4.4\" /><path d=\"M12 3.6v2M12 18.4v2M20.4 12h-2M5.6 12h-2M17.94 6.06l-1.42 1.42M7.48 16.52l-1.42 1.42M17.94 17.94l-1.42-1.42M7.48 7.48 6.06 6.06\" />",
  "download": "<path d=\"M12 3.8v11.4M7.6 11.2 12 15.6l4.4-4.4M4.6 19.4h14.8\" />",
  "camera": "<path d=\"M3.6 8.8a2 2 0 0 1 2-2h1.9l1.3-2.1h6.4l1.3 2.1h1.9a2 2 0 0 1 2 2v8.4a2 2 0 0 1-2 2H5.6a2 2 0 0 1-2-2Z\" /><circle cx=\"12\" cy=\"12.8\" r=\"3.3\" />",
  "swap": "<path d=\"M4.4 8.2h14.4M15.2 4.6l3.6 3.6-3.6 3.6M19.6 15.8H5.2M8.8 12.2l-3.6 3.6 3.6 3.6\" />"
};
const aliases = {home:'house',settings:'gear',search:'magnifier',back:'chevronLeft',next:'chevronRight',close:'xmark',spark:'sparkles'};
const financeIcons = {
  globe:'<circle cx="12" cy="12" r="8.2"/><path d="M3.8 12h16.4M12 3.8c2.1 2.2 3.2 5.1 3.2 8.2s-1.1 6-3.2 8.2c-2.1-2.2-3.2-5.1-3.2-8.2s1.1-6 3.2-8.2Z"/>',
  printer:'<path d="M7 8V4h10v4M7 17H4V9h16v8h-3M7 14h10v7H7zM16 12h1"/>',
  pressureGauge:'<circle cx="12" cy="12" r="8"/><path d="M8 16h8m-4-4 3-3M7 11h.1m3-4h.1m6.8 4h.1"/><circle cx="12" cy="12" r="1"/>',
  grip:'<path d="M9 6h.01m6 0h.01M9 12h.01m6 0h.01M9 18h.01m6 0h.01" stroke-width="2.7"/>',
  wallet:'<rect x="3.5" y="6" width="17" height="13" rx="2.6"/><path d="M4.6 6 16 3.8M20.5 10.1h-5.3a2.4 2.4 0 0 0 0 4.8h5.3m-4.9-2.4h.1"/>',
  card:'<rect x="3.5" y="5.5" width="17" height="13" rx="2.4"/><path d="M3.5 9.5h17M6.5 15h4"/>',
  basket:'<path d="M3.5 10h17l-2.3 8.3a1.6 1.6 0 0 1-1.6 1.2H7.4a1.6 1.6 0 0 1-1.6-1.2L3.5 10Zm4-1L10 4.5M16.5 9 14 4.5m-4.5 8v3.8m5-3.8v3.8"/>',
  bag:'<path d="M5 8h14l1.2 11.6H3.8L5 8Zm4 1V6a3 3 0 0 1 6 0v3"/>',
  cup:'<path d="M4.5 6.5h12v5.3A5.2 5.2 0 0 1 11.3 17H9.7a5.2 5.2 0 0 1-5.2-5.2V6.5Zm12 1h2a2 2 0 0 1 0 4h-2M3.5 20h15"/>',
  car:'<path d="M4 10l2-5h12l2 5v6.8H4V10Zm0 0h16M6 17v2m12-2v2M7 13h2m6 0h2"/>',
  tag:'<path d="M4 4.5h7.4l8.4 8.4a1.4 1.4 0 0 1 0 2l-5 5a1.4 1.4 0 0 1-2 0L4 11V4.5Z"/><circle cx="8.3" cy="8.6" r="1"/>',
  leaf:'<path d="M5 19C3 9 8 5 19.5 4.5 20 15.5 15 21 5 19Zm0 0 9-9"/>',
  plane:'<path d="M3.5 10.5 11 12l6.5-6.5c2-2 4-.5 2 1.8l-6.6 6.6 1.5 7-2-.5-2.8-5.1-3 1-.7 2-1.4-.3-.8-3.5L2 12.5Z"/>',
  eye:'<path d="M3 12s3.2-5.4 9-5.4 9 5.4 9 5.4-3.2 5.4-9 5.4S3 12 3 12Z"/><circle cx="12" cy="12" r="2.2"/>',
  hidden:'<path d="M3.5 4 20.5 20M6 7.5C4 9 3 12 3 12s3.2 5.4 9 5.4c1.4 0 2.6-.3 3.7-.8M10 6.8a9 9 0 0 1 2-.2c5.8 0 9 5.4 9 5.4a12 12 0 0 1-1.8 2.5"/>',
  cash:'<rect x="3.5" y="6" width="17" height="12" rx="2.4"/><circle cx="12" cy="12" r="2.7"/><path d="M6.5 12h.2m10.6 0h.2"/>',
  coin:'<circle cx="12" cy="12" r="8"/><path d="M14.4 8.6h-3a1.7 1.7 0 0 0 0 3.4h1.2a1.7 1.7 0 0 1 0 3.4h-3M12 7v1.6m0 6.8V17"/>',
  savings:'<path d="M8 4h8m-7 0v3a5 5 0 0 0-3 4.5V18a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-6.5A5 5 0 0 0 15 7V4M6.2 13h11.6m-7 3.5h2.4"/>',
  receipt:'<path d="M6 4.5h12v15l-2-1.4-2 1.4-2-1.4-2 1.4-2-1.4-2 1.4zm3.3 4.6h5.4m-5.4 3.7h5.4"/>',
  incoming:'<path d="M17.5 6.5 6.5 17.5m0-7.5v7.5H14"/>',
  outgoing:'<path d="m6.5 17.5 11-11m-7.5 0h7.5V14"/>',
  bolt:'<path d="m13.5 3-8 10h5.3l-.3 8 8-10h-5.3z"/>',
  droplet:'<path d="M12 3.2c3.5 4 6.3 7 6.3 10.2a6.3 6.3 0 0 1-12.6 0c0-3.2 2.8-6.2 6.3-10.2Z"/><path d="M9 14.4a3 3 0 0 0 2.7 2.7"/>',
  phone:'<rect x="6.5" y="3.5" width="11" height="17" rx="2.4"/><path d="M10.5 6.3h3m-1.6 11.4h.2"/>',
  subscription:'<rect x="3.5" y="5.8" width="17" height="12.4" rx="2.7"/><path d="m10.5 9.2 4.5 2.8-4.5 2.8z"/>',
  cutlery:'<path d="M5 4v5a2.5 2.5 0 0 0 5 0V4M7.5 4v16m10 0V4c-2.1 1-3.5 3.8-3.5 7v2h3.5"/>',
  wrench:'<path d="M20 6.8a4.6 4.6 0 0 1-5.7 5.7l-6.7 6.7a2 2 0 0 1-2.8-2.8l6.7-6.7a4.6 4.6 0 0 1 5.7-5.7l-2.6 2.6 2.8 2.8z"/>',
  paw:'<path d="M12 12.5c2.2 0 5.9 3.1 5.9 5.2 0 1.5-1.3 2.3-2.6 1.9-1.3-.4-2.1-1-3.3-1s-2 .6-3.3 1c-1.3.4-2.6-.4-2.6-1.9 0-2.1 3.7-5.2 5.9-5.2Z"/><circle cx="5.4" cy="10.8" r="1.5"/><circle cx="9.5" cy="6.8" r="1.7"/><circle cx="14.5" cy="6.8" r="1.7"/><circle cx="18.6" cy="10.8" r="1.5"/>',
  family:'<circle cx="9" cy="7.8" r="3"/><circle cx="17.4" cy="10.4" r="2.2"/><path d="M3.3 19v-1.6a4.2 4.2 0 0 1 4.2-4.2h3a4.2 4.2 0 0 1 4.2 4.2V19m1.9-4.2h1.2a3.1 3.1 0 0 1 3.1 3.1V19"/>',
  book:'<path d="M12 6.4C10 4.8 7 4.5 3.5 5.4v13c3.5-.9 6.5-.6 8.5 1 2-1.6 5-1.9 8.5-1v-13c-3.5-.9-6.5-.6-8.5 1Zm0 0v13"/>',
  pill:'<rect x="4" y="8" width="16" height="8" rx="4" transform="rotate(-45 12 12)"/><path d="m9.2 9.2 5.6 5.6"/>',
  dumbbell:'<path d="M8.2 12h7.6M3.5 10v4m17-4v4M5.5 8h2.7v8H5.5zm10.3 0h2.7v8h-2.7z"/>',
  shirt:'<path d="m8.6 4.2-5 2.7 1.7 4.5 2.3-.8v9h8.8v-9l2.3.8 1.7-4.5-5-2.7c-.7 2.6-6.1 2.6-6.8 0Z"/>',
  briefcase:'<rect x="3.4" y="8" width="17.2" height="11" rx="2.2"/><path d="M9 8V5.8h6V8M3.4 12.1h17.2m-8.6-1.1v2.2"/>',
  train:'<rect x="5.6" y="3.8" width="12.8" height="14.5" rx="3.4"/><path d="M5.6 11.8h12.8M12 4v7.8m-4.2 6.4-1.6 2m10-2 1.6 2M9.3 15.1h.1m5.2 0h.1"/>',
  fuel:'<path d="M4 20h10M5.5 20V5.4A1.4 1.4 0 0 1 6.9 4h4.2a1.4 1.4 0 0 1 1.4 1.4V20m-7-10.5h7m0 3h1.9a1.7 1.7 0 0 1 1.7 1.7v2.2a1.8 1.8 0 0 0 3.6 0V9.2l-3.1-3m3.1 4.4h-1.5l-1.5-1.5"/>',
  bike:'<circle cx="5.7" cy="16" r="3.3"/><circle cx="18.3" cy="16" r="3.3"/><path d="m5.7 16 3.5-6.1 3.2 6.1h-6.7m6.7 0 3-6.2m2.9 6.2-3.5-8h2.5m-9.5 0h2.3"/>',
  devices:'<path d="M12.4 15.5H5.2a1.6 1.6 0 0 1-1.6-1.6V6.2a1.6 1.6 0 0 1 1.6-1.6h12.2a1.6 1.6 0 0 1 1.6 1.6v1.4m-8.4 8v3.8m-3 0h4.6"/><rect x="14" y="9" width="6.8" height="10.7" rx="1.5"/><path d="M17.3 17.4h.2"/>',
};
const icon = (name, extra='') => `<svg class="icn ${extra}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="var(--icon-stroke)" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${financeIcons[name] || upstreamIcons[aliases[name] || name] || upstreamIcons.list}</svg>`;
const sourceLink = () => `<footer class="mm-source"><div>© 2026 Renat K. (renat2985) · <a href="https://github.com/renat2985/pressure" target="_blank" rel="noopener noreferrer">MyWorld Pressure · GitHub</a></div><a href="?source=1">${t('Исходный код · AGPL‑3.0')}</a></footer>`;
const pageHead = (title,subtitle='',actions='') => `<header class="hdr"><div><h1>${esc(title)}</h1>${subtitle ? `<p class="sub">${esc(subtitle)}</p>` : ''}</div>${actions? `<div class="hdr-actions">${actions}</div>`:''}</header>`;
const iconButton = (glyph,label,action,id='') => `<button type="button" class="iconbtn" data-act="${action}" data-id="${esc(id)}" aria-label="${esc(label)}">${icon(glyph)}</button>`;
const btn = (label, action, id='', style='tinted sm', disabled=false) => `<button type="button" class="btn ${style}" data-act="${action}" data-id="${esc(id)}"${disabled?' disabled':''}>${esc(label)}</button>`;
const section = (title,action='') => `<div class="mm-section mm-between"><h2>${esc(title)}</h2>${action}</div>`;
const tile = (glyph,color='') => `<span class="mm-tile" ${color?`data-color="${esc(color)}"`:''}>${icon(glyph)}</span>`;
const mini = (glyph,color='') => `<span class="mm-mini" data-color="${esc(color)}" aria-hidden="true">${icon(glyph)}</span>`;
const empty = text => `<div class="mm-block mm-empty">${esc(text)}</div>`;
function row(glyph,color,title,subtitle,action='',id='',end='',illustration='',pressed=null,detail='') {
  const html = `${illustration || tile(glyph,color)}<span class="mm-grow"><span>${esc(title)}</span>${subtitle?`<span class="mm-meta">${esc(subtitle)}</span>`:''}${detail?`<span class="mm-meta mm-read-note">${esc(detail)}</span>`:''}</span>${end || (action?icon('next','mm-chev'):'')}`;
  if (!action) return `<div class="mm-row">${html}</div>`;
  return `<button type="button" class="mm-row" data-act="${action}" data-id="${esc(id)}"${pressed===null?'':` aria-pressed="${pressed}"`}>${html}</button>`;
}
const block = rows => `<div class="mm-block">${rows.join('')}</div>`;
const pill = (color,value) => `<span class="mm-amount ${color}">${esc(value)}</span>`;
function seg(items, on, action) {
  const index=Math.max(0,items.findIndex(i=>i[0]===on));
  return `<div class="seg" style="--n:${items.length};--i:${index}"><span class="seg-sel" aria-hidden="true"></span>${items.map(([id,label])=>`<button type="button" class="${id===on?'on':''}" aria-pressed="${id===on}" data-act="${action}" data-id="${esc(id)}">${esc(label)}</button>`).join('')}</div>`;
}
function pickerIcon(name,item) {
  if (!item) return '';
  if (name==='icon') return mini(item.id,'brand');
  if (['accent','color'].includes(name)) return `<span class="mm-picker-swatch${name==='accent'?' mm-accent-swatch':''}" data-color="${esc(item.id)}" aria-hidden="true"></span>`;
  if (item.icon) return mini(item.icon,item.color);
  if (name==='theme') return mini(item.id==='light'?'sun':item.id==='dark'?'moon':'settings','sky');
  return '';
}
function pickerSummary(name,items,values) {
  const selected=items.filter(item=>values.includes(item.id));
  return pickerIcon(name,selected.length===1?selected[0]:null)
    + `<span class="mm-picker-value">${esc(selected.map(item=>item.label).join(', ')||t('All'))}</span>`
    + icon('chevronDown','mm-picker-chevron');
}
function choose(name,items,value,attrs='',title='') {
  const picked=items.some(item=>item.id===value)?value:(items[0]?.id||'');
  return `<span class="mm-picker" data-picker-name="${name}" data-picker-title="${esc(title)}" data-picker-options="${esc(JSON.stringify(items))}">
    <input type="hidden" name="${name}" value="${esc(picked)}" ${attrs}>
    <button class="field mm-picker-trigger" type="button" aria-haspopup="dialog" ${title?`aria-label="${esc(title)}"`:''} ${items.length?'':'disabled'}>${pickerSummary(name,items,[picked])}</button></span>`;
}
const pickerOptions = wrapper => JSON.parse(wrapper.dataset.pickerOptions);
function pickerTitle(trigger) {
  const wrapper=trigger.closest('.mm-picker');
  return wrapper.dataset.pickerTitle || wrapper.closest('.mm-field-group')?.querySelector(':scope > span')?.textContent || t('Choose an option');
}
function labelPicker(trigger) {
  const selection=trigger.querySelector('.mm-picker-value').textContent;
  trigger.setAttribute('aria-label',pickerTitle(trigger)+': '+selection);
}
const labelPickers = root => root.querySelectorAll('.mm-picker-trigger').forEach(labelPicker);
function updatePicker(field,items,value=field.value) {
  const wrapper=field.closest('.mm-picker');
  const trigger=wrapper.querySelector('button');
  wrapper.dataset.pickerOptions=JSON.stringify(items);
  field.value=items.some(item=>item.id===value)?value:(items[0]?.id||'');
  trigger.innerHTML=pickerSummary(field.name,items,[field.value]);
  trigger.disabled=field.disabled||!items.length;
  labelPicker(trigger);
}
let activePicker;
function openPicker(trigger) {
  if (pickerDialog.open) return;
  const wrapper=trigger.closest('.mm-picker');
  const name=wrapper.dataset.pickerName;
  const title=pickerTitle(trigger);
  const items=pickerOptions(wrapper);
  const multiple=wrapper.hasAttribute('data-multiple');
  const values=new Set(Array.from(wrapper.querySelectorAll('input'),input=>input.value));
  activePicker={trigger,wrapper,name,items,multiple,values};
  const search=items.length>8||['historyTag','medicine','preset'].includes(name);
  pickerDialog.innerHTML=`<div class="mm-sheet-handle" aria-hidden="true"><div class="grab"></div></div>
    <div class="mm-sheet-head"><h3 id="mm-picker-title" tabindex="-1" autofocus>${esc(title)}</h3><button class="iconbtn" data-picker-close aria-label="${t('Close')}">${icon('close')}</button></div>
    ${search?`<div class="picker-search kb-lift"><input class="field" type="search" data-picker-search aria-label="${t('Search options')}" placeholder="${t('Search options')}"></div>`:''}
    <div class="sect-b" data-picker-rows></div>
    ${multiple?`<div class="mm-picker-footer"><button type="button" class="btn primary" data-picker-done>${t('Done')}</button></div>`:''}`;
  renderPickerRows();
  pickerDialog.showModal();
  pickerDialog.querySelector("#mm-picker-title").focus({preventScroll:true});
  pickerDialog.scrollTop=0;
  updateKeyboardInset();
}
function renderPickerRows() {
  const {name,items,values}=activePicker;
  const search=pickerDialog.querySelector('[data-picker-search]')?.value.trim().toLocaleLowerCase(locale)||'';
  const rows=items.map((item,index)=>({item,index})).filter(({item})=>item.label.toLocaleLowerCase(locale).includes(search));
  pickerDialog.querySelector('[data-picker-rows]').innerHTML=rows.length?rows.map(({item,index})=>
    `<button type="button" class="lrow tap mm-picker-option" data-picker-index="${index}" aria-pressed="${values.has(item.id)}">${pickerIcon(name,item)}<span class="lrow-m"><span class="lrow-t">${esc(item.label)}</span></span>${values.has(item.id)?icon('checkCircle','lrow-k'):''}</button>`
  ).join(''):`<div class="mm-empty">${t('No matching options.')}</div>`;
}
function applyPicker(values) {
  const {wrapper,name,items,trigger,multiple}=activePicker;
  if (multiple) {
    wrapper.querySelectorAll('input').forEach(input=>input.remove());
    for (const value of values) {
      const input=document.createElement('input');
      Object.assign(input,{type:'hidden',name,value});
      wrapper.prepend(input);
    }
    trigger.innerHTML=pickerSummary(name,items,values);
    labelPicker(trigger);
    pickerDialog.close();
  } else {
    const field=wrapper.querySelector('input');
    updatePicker(field,items,values[0]);
    pickerDialog.close();
    field.dispatchEvent(new Event('change',{bubbles:true}));
  }
}
const fLabel = (label,input) => input.startsWith('<span class="mm-picker"')
  ? `<div class="mm-field-group"><span>${esc(label)}</span>${input}</div>`
  : `<label><span>${esc(label)}</span>${input}</label>`;
const textField = (name,value='',attrs='') => `<input class="field" name="${name}" value="${esc(value)}" ${attrs}>`;
const check = (name,label,state) => `<label class="mm-check"><input type="checkbox" name="${name}" ${state?'checked':''}> ${esc(label)}</label>`;
function dateControl(name,value,attrs='') {
  return `<span class="mm-date">${icon('calendar')}<span class="mm-date-output" aria-hidden="true">${esc(labelDate(value)||t('Выберите дату'))}</span>
    <input type="date" name="${name}" value="${esc(value)}" min="1900-01-01" max="2099-12-31" ${attrs}></span>`;
}
const fileField = (name,accept,attributes='') => `<input class="field" type="file" name="${name}" accept="${accept}" ${attributes}>`;
function syncDate(input) {
  const output=input.closest('.mm-date')?.querySelector('.mm-date-output');
  if (output) output.textContent=labelDate(input.value)||t('Выберите дату');
}
function updateKeyboardInset() {
  const {bottomInset,visualHeight}=sheetKeyboardInsets(window);
  for (const sheet of [dialog,pickerDialog]) {
    if (!sheet.open) continue;
    sheet.style.setProperty('--picker-keyboard-bottom',bottomInset+'px');
    sheet.style.setProperty('--picker-visual-height',visualHeight+'px');
  }
}
window.visualViewport?.addEventListener('resize',updateKeyboardInset);
window.visualViewport?.addEventListener('scroll',updateKeyboardInset);
function showDialog(title,content) {
  const opening=!dialog.open;
  if (opening) submitter=document.activeElement;
  dialog.innerHTML=`<div class="mm-sheet-handle" aria-hidden="true"><div class="grab"></div></div><div class="mm-sheet-head"><h3 id="mm-dialog-title" tabindex="-1" autofocus>${esc(title)}</h3>${iconButton('close',t("Close"),'close')}</div>${content}`;
  labelPickers(dialog);
  if (opening) dialog.showModal();
  dialog.querySelector("#mm-dialog-title").focus({preventScroll:true});
  dialog.scrollTop=0;
  updateKeyboardInset();
}
function form(title, action, id, fields, label=t('Сохранить'), foot='') {
  showDialog(title,`<form class="mm-form kb-lift" data-form="${action}" data-id="${esc(id)}">
    <p class="mm-error" role="alert"></p>${fields}<button class="btn primary" type="submit">${esc(label)}</button>${foot}</form>`);
}
function routeTrail() {
  const trail=history.state?.pressureTrail;
  return Array.isArray(trail) && trail.at(-1)===route()?trail:[route()];
}
function writeRoute(trail,{replace=false,motion='PUSH'}={}) {
  const value=trail.at(-1);
  const url=value?'#'+value:location.pathname+location.search;
  const state={pressureTrail:trail};
  if (replace) history.replaceState(state,'',url);
  else history.pushState(state,'',url);
  render(motion);
}
function route() {
  const name=location.hash.slice(1);
  return ['history','stats','medicines','settings','settings/profile','settings/data','settings/accounts','settings/sharing'].includes(name)?name:'';
}
let tabDestination;
function go(value,{tab=false}={}) {
  if (tabDestination!==undefined) {
    if (tab) tabDestination=value;
    return;
  }
  if (route()===value) { window.scrollTo(0,0); render(); return; }
  const trail=routeTrail();
  if (tab) {
    // The bottom tabs share one history entry. Only screens opened from it add depth.
    if (trail.length===1) writeRoute([value],{replace:true});
    else {
      tabDestination=value;
      history.go(1-trail.length);
    }
    return;
  }
  const ancestor=trail.lastIndexOf(value);
  if (ancestor>=0) history.go(ancestor-trail.length+1);
  else if (!value || route().startsWith(value+'/')) writeRoute([...trail.slice(0,-1),value],{replace:true,motion:'POP'});
  else writeRoute([...trail,value]);
}
const app=document.querySelector('#app'), nav=document.querySelector('#tabbar');
const dialog=document.querySelector('#mm-dialog'), pickerDialog=document.querySelector('#mm-picker-dialog');
let csrf=document.querySelector('meta[name=csrf]').content;
const loadedBuild=document.querySelector('meta[name=pressure-build]').content;
const language=document.documentElement.lang;
const locale={ru:'ru-RU',en:'en-GB',lv:'lv-LV'}[language]||'ru-RU';
const dictionary=<?= jsonText((object)pressureTranslations()) ?>;
const strings={
  All:'Все',Close:'Закрыть',Done:'Готово','Choose an option':'Выберите вариант','No matching options.':'Ничего не найдено.',
  'Search options':'Поиск по списку','Refreshing…':'Обновление…',
  'Data refreshed.':'Данные обновлены.','Could not refresh data. Please try again.':'Не удалось обновить данные.',
  'Pull down to refresh':'Потяните вниз, чтобы обновить','Release to refresh':'Отпустите для обновления',
};
const t=key=>{const source=strings[key]||key;return dictionary[source]||source;};
const esc=value=>String(value??'').replace(/[&<>"']/g,char=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[char]);
let journal, currentRoute, submitter, requestBusy=false, toastTimer;
let period=30, windowHours=4, focusDay='', weekOffset=0, medicine=null, selectedDose=null, routineMetric='systolic', routineDay='', filterType='', filterTag='', query='', filteredDay='';
const typeOptions=[{id:'',label:t('Все записи'),icon:'list',color:'brand'},{id:'reading',label:t('Измерения'),icon:'heart',color:'brand'},{id:'dose',label:t('Лекарства'),icon:'pill',color:'violet'}];
const daysFormat=new Intl.NumberFormat(locale,{style:'unit',unit:'day',unitDisplay:'long'});
const countRules=new Intl.PluralRules(locale);
const measurementCount=count=>count+' '+t(({one:'замер',few:'замера'})[countRules.select(count)]||'замеров');
const periodOptions=[7,14,21,30,90].map(days=>[String(days),daysFormat.format(days)]);
const windowOptions=[1,2,4,8].map(hours=>({id:String(hours),label:hours+(' '+t('ч')),icon:'clock',color:'sky'}));
const themeOptions=[{id:'dark',label:t('Тёмная'),icon:'moon',color:'violet'},{id:'light',label:t('Светлая'),icon:'sun',color:'gold'},{id:'auto',label:t('Как в системе'),icon:'settings',color:'sky'}];
const accentOptions=Object.entries({brand:t('Лайм'),sky:t('Голубой'),orange:t('Оранжевый'),violet:t('Фиолетовый'),pink:t('Розовый'),red:t('Красный'),teal:t('Бирюзовый'),gold:t('Жёлтый')}).map(([id,label])=>({id,label}));
const standaloneMode=matchMedia('(display-mode: standalone)');
let installPrompt, installedHere=false;
function syncInstallButtons() {
  const installed=installedHere||standaloneMode.matches||navigator.standalone===true;
  document.querySelectorAll('[data-act=installApp], .app-install-banner').forEach(element=>element.hidden=installed);
}
window.addEventListener('beforeinstallprompt',event=>{event.preventDefault();installPrompt=event;});
window.addEventListener('appinstalled',()=>{installedHere=true;installPrompt=undefined;syncInstallButtons();});
standaloneMode.addEventListener('change',syncInstallButtons);
function installHelp() {
  const steps=(name,items)=>'<section class="mm-install-steps"><h4>'+name+'</h4><ol>'+items.map(item=>'<li>'+item+'</li>').join('')+'</ol></section>';
  const apple=/iPhone|iPad|iPod/i.test(navigator.userAgent)||(navigator.platform==='MacIntel'&&navigator.maxTouchPoints>1);
  const android=/Android/i.test(navigator.userAgent);
  const iphone=steps('iPhone / iPad',[t('Откройте страницу в Safari и нажмите «Поделиться».'),t('Выберите «На экран Домой».'),t('Включите «Открывать как веб-приложение», если есть такой пункт, и нажмите «Добавить».')]);
  const chrome=steps('Android',[t('Откройте страницу в Chrome и нажмите ⋮.'),t('Выберите «Установить приложение» или «Добавить на главный экран».')]);
  showDialog(t('Установить приложение'),('<div class="mm-install"><div class="mm-actions"><img class="mm-install-icon" src="?app-icon=180&amp;v=<?= PRESSURE_ICON_VERSION ?>" alt="" width="48" height="48"><strong>'+t('Дневник на главном экране')+'</strong></div>')
    +(apple?iphone:android?chrome:iphone+chrome)+('<p class="mm-hint">'+t('Для чтения и сохранения записей нужно подключение к вашему серверу.')+'</p></div>'));
}
async function installApp() {
  const prompt=installPrompt;
  if (!prompt) {installHelp();return;}
  installPrompt=undefined;
  try {
    const result=await prompt.prompt();
    const choice=result?.outcome?result:await prompt.userChoice;
    if(choice?.outcome==='accepted'){installedHere=true;syncInstallButtons();}
  } catch {installHelp();}
}
const textSizeKey='myworld.pressure.text-size';
const textSizes=[{id:'normal',label:t('Обычный размер')},{id:'large',label:t('Крупный текст')}];
let textSize='normal';
try { if (localStorage.getItem(textSizeKey)==='large') textSize='large'; } catch {}
document.documentElement.dataset.textSize=textSize;
function setTextSize(id) {
  if (!textSizes.some(option=>option.id===id)) return;
  textSize=id;
  try { localStorage.setItem(textSizeKey,id); } catch {}
  document.documentElement.dataset.textSize=id;
}
const languageOptions=[['en','English'],['ru','Русский'],['lv','Latviešu']];
const languageName=()=>languageOptions.find(([code])=>code===language)?.[1]||'English';
function languageUrl(code) {
  const url=new URL(location.href);
  url.searchParams.set('lang',code);
  return url.href;
}
function loginLanguageMenu() {
  const links=languageOptions.map(([code,label])=>`<a href="${esc(languageUrl(code))}" lang="${code}" ${code===language?'aria-current="true"':''}>${label}</a>`).join('');
  return `<div class="login-language"><button type="button" class="login-language-trigger" aria-expanded="false" aria-controls="login-language-options" aria-label="${esc(t('Язык'))} (${language.toUpperCase()})">${icon('globe')}<span>${language.toUpperCase()}</span></button><nav id="login-language-options" class="login-language-options" aria-label="${esc(t('Язык'))}" hidden>${links}</nav></div>`;
}
function languageSettings() {
  showDialog(t('Язык'),block(languageOptions.map(([code,label])=>row('globe','sky',label,'','changeLanguage',code,
    code===language?icon('checkCircle','lrow-k'):'<span></span>','',code===language))));
}
function changeLanguage(code) {
  if (!languageOptions.some(([id])=>id===code)) return;
  dialog.close();
  if (code!==language) location.assign(languageUrl(code));
}
function applyTheme() {
  if (journal?.signedIn) pressureAppearance.apply(journal.preferences,!journal.workspace);
  else pressureAppearance.apply();
  document.title=journal?.signedIn?journal.preferences.name:t('Дневник давления');
}
pressureAppearance.systemTheme.addEventListener('change',applyTheme);
function accept(next) {
  if (!journal?.signedIn || journal.preferences.hours!==next.preferences.hours) windowHours=next.preferences.hours;
  journal=next;
  applyTheme();
}
async function call(action,data) {
  const params=new URLSearchParams({api:action});
  if(workspaceId()&&data?.action!=='joinShare')params.set('workspace',workspaceId());
  if(action==='state'||action==='change')params.set('timezone',browserTimezone());
  const response=await fetch('?'+params,data===undefined?{cache:'no-store'}:{
    method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':csrf},body:JSON.stringify({...data,accountKey:journal?.account?.id})
  });
  const result=await response.json();
  if (!response.ok) throw Object.assign(Error(result.error||t('Запрос не выполнен.')),{code:result.code});
  if (action==='state') {
    const updated=response.headers.get('X-Pressure-CSRF');
    if (/^[a-f0-9]{48}$/.test(updated)) csrf=updated;
    result.appBuild=response.headers.get('X-Pressure-Build');
  }
  return result;
}
const ordered=()=>Object.entries(journal.entries).sort((a,b)=>a[1].timestamp-b[1].timestamp);
const shortDateFormat=new Intl.DateTimeFormat(locale,{day:'numeric',month:'short',timeZone:'UTC'});
const labelDate=at=>at?shortDateFormat.format(dateObject(at.slice(0,10))):'';
const time=at=>at.slice(11,16);
const stamp=at=>labelDate(at)+' · '+time(at);
const bp=entry=>entry.systolic+'/'+entry.diastolic;
const dateObject=day=>new Date(day+'T12:00:00Z');
const dayMs=86400000;
const dayShift=(day,n)=>new Date(dateObject(day).getTime()+n*dayMs).toISOString().slice(0,10);
const today=()=>localNow().slice(0,10);
const weekday=(day,width)=>dateObject(day).toLocaleDateString(locale,{timeZone:'UTC',weekday:width});
const browserTimezone=()=>Intl.DateTimeFormat().resolvedOptions().timeZone||'UTC';
let dateFormatter, formatterZone;
function localDateTime(date=new Date(), zone=browserTimezone()) {
  if (!dateFormatter||formatterZone!==zone) {
    dateFormatter=new Intl.DateTimeFormat('sv-SE',{timeZone:zone,year:'numeric',month:'2-digit',day:'2-digit',hour:'2-digit',minute:'2-digit'});
    formatterZone=zone;
  }
  const p=Object.fromEntries(dateFormatter.formatToParts(date).map(part=>[part.type,part.value]));
  return p.year+'-'+p.month+'-'+p.day+'T'+p.hour+':'+p.minute;
}
const localNow=()=>localDateTime();
const localEntry=(entry,zone)=>localDateTime(new Date(entry.timestamp*1000),zone);
const entryDay=entry=>localEntry(entry).slice(0,10);
function inPeriod(entry) {
  const day=entryDay(entry), now=today();
  return day>=dayShift(now,1-period)&&day<=now;
}
function tagsOf(entry) {return entry.tags||[];}
const tagLabel=tag=>tag.startsWith('#')?tag:'#'+tag;
function tagChips(entry) {
  const tags=tagsOf(entry);
  if (!tags.length) return '';
  return ('<div class="mm-label-chips" aria-label="'+t('Метки')+'">')+tags.map(tag=>{
    const label=tagLabel(tag);
    return '<button type="button" class="mm-label-chip" data-act="tagHistory" data-id="'+esc(tag)
      +'" aria-label="'+esc((t('Фильтр по метке')+' ')+label)+'">'+esc(label)+'</button>';
  }).join('')+'</div>';
}
function journalRow([id,e],showDate) {
  const dose=e.type==='dose', at=localEntry(e);
  const subtitle=[showDate?stamp(at):time(at),dose?e.dose:''].filter(Boolean).join(' · ');
  return '<div class="mm-tx-item pressure-journal-item">'+tile(dose?'pill':'heart',dose?'violet':'brand')
    +'<div class="mm-grow"><button type="button" class="pressure-journal-record" data-act="record" data-id="'+esc(id)+'">'
    +'<span>'+esc(dose?e.name:t('Измерение'))+'</span>'+(dose?icon('next','pressure-journal-next'):journalMetrics(e))+'</button>'
    +'<div class="pressure-journal-meta"><span class="mm-meta">'+esc(subtitle)+'</span>'+tagChips(e)+'</div>'
    +(e.note?'<span class="mm-meta mm-read-note">'+esc(e.note)+'</span>':'')+'</div></div>';
}
function journalMetrics(entry) {
  const pulse=entry.pulse??'—';
  return '<span class="pressure-recent-metrics"><span class="pressure-recent-metric pressure-recent-pulse" aria-label="'
    +esc(pulse==='—'?t('Пульс не записан'):(t('Пульс')+' ')+pulse+(' '+t('уд/мин')))+'">'+icon('heart')+esc(pulse)
    +'</span><span class="pressure-recent-metric mm-token" aria-label="'+esc((t('Давление')+' ')+bp(entry)+(' '+t('мм рт. ст.')))+'">'
    +icon('pressureGauge')+bp(entry)+'</span></span>';
}
const journalBlock=(items,showDate=false)=>block(items.map(item=>journalRow(item,showDate)));
const walletAvailable=<?= is_file(__DIR__.'/wallet.php')?'true':'false' ?>;
const walletLink=(label,fragment='')=>'<a class="btn ghost sm mm-app-switch" href="wallet.php'+fragment+'" target="_self">'+icon('wallet')+esc(label)+'</a>';
const legacyAccess=new URLSearchParams(location.search).get('legacy')==='1';
let registering=location.hash==='#register';
function installPromotion() {
  return `<section class="card app-install-banner"><div class="app-install-content">
    <img class="mm-install-icon" src="?app-icon=180&amp;v=<?= PRESSURE_ICON_VERSION ?>" width="46" height="46" alt="">
    <div class="app-install-copy"><h2>${esc(t('Дневник давления на главном экране'))}</h2><p class="mm-hint">${esc(t('Открывайте дневник одним касанием.'))}</p></div>
    <button class="btn tinted sm app-install-action" type="button" data-act="installApp" aria-label="${esc(t('Установить приложение'))}" aria-haspopup="dialog">${icon('download')}<span>${esc(t('Установить'))}</span></button>
  </div></section>`;
}
function loginPage(error='') {
  nav.hidden=true; document.body.classList.add('no-tabbar');
  const legacyLogin=Boolean(legacyAccess&&journal?.walletAccounts&&journal.legacyAvailable);
  const setup=journal?.setup, accounts=journal?.accounts&&!legacyLogin, prepare=Boolean(accounts&&registering&&journal?.registrationOpen);
  const title=setup?t('Создать журнал'):prepare?t('Создать аккаунт'):legacyLogin?t('Войти в старый дневник'):t('Войти');
  const subtitle=setup?t('Создайте пароль для своего журнала'):journal?.walletAccounts&&!legacyLogin?t('Вход с аккаунтом MyWorld'):t('Давление, пульс и лекарства');
  app.innerHTML='<article class="page mm-page mm-login">'
    +'<div class="mm-login-top"><div class="mm-login-emblem" aria-hidden="true"><span>'+icon('pressureGauge')+'</span>'+icon('spark')+icon('heart')+'</div>'+loginLanguageMenu()+'</div>'
    +pageHead(t('Дневник давления'),subtitle)
    +'<div class="card"><form class="mm-form" data-form="'+(prepare?'register':'login')+'">'
    +(invitationToken()?('<p class="mm-hint">'+t('Войдите в свой аккаунт, чтобы принять приглашение.')+'</p>'):'')
    +(accounts?accountFields(prepare):'')+fLabel(setup||prepare?t('Новый пароль'):t('Пароль'),textField('password','',
      'type="password" maxlength="72" required '+(setup||prepare?'minlength="10" autocomplete="new-password"':'autocomplete="current-password"')))
    +check('remember',t('Оставаться в системе на этом устройстве 30 дней'),journal?.rememberDefault!==false)
    +'<p class="mm-error" role="alert">'+esc(error)+'</p><button class="btn primary" type="submit">'+title+'</button>'
    +(accounts&&journal?.registrationOpen?btn(prepare?t('Вернуться ко входу'):t('Создать аккаунт'),'toggleRegistration'):'')
    +(legacyLogin?'<a class="btn ghost" href="'+esc(location.pathname)+('">'+t('Войти с аккаунтом MyWorld')+'</a>'):'')+'</form></div>'
    +installPromotion()+sourceLink()+'</article>';
  syncInstallButtons();
}
function calendar(items) {
  const now=today(), active=focusDay||now;
  const monday=dayShift(now,-((dateObject(now).getUTCDay()+6)%7)+7*weekOffset);
  const days=Array.from({length:7},(_,i)=>dayShift(monday,i));
  const counts=new Map();
  for (const [,entry] of items) {
    const day=entryDay(entry);
    counts.set(day,(counts.get(day)||0)+1);
  }
  const peak=Math.max(...days.map(day=>counts.get(day)||0));
  return '<div class="card"><div class="mm-between mm-week-head">'+iconButton('back',t('Предыдущая неделя'),'week','-1')
    +'<strong>'+esc(weekOffset?(t('Неделя с')+' ')+labelDate(monday):t('Эта неделя'))+'</strong>'
    +iconButton('next',t('Следующая неделя'),'week','1')+'</div><div class="week">'
    +days.map(day=>{
      const count=counts.get(day)||0;
      const opacity=peak ? (0.3+0.7*count/peak).toFixed(2) : '1';
      return `<button type="button" class="wday ${active===day?'on ':''}${day===now?'today':''}" data-act="day" data-id="${day}"
        aria-pressed="${active===day}" aria-label="${esc(labelDate(day)+' '+t('· записей')+' '+count)}">
        <div class="lbl">${esc(weekday(day,'short'))}</div><div class="num">${Number(day.slice(8))}</div>
        <div class="dot ${count?'done':''}" style="opacity:${opacity}" aria-hidden="true"></div></button>`;
    }).join('')
    +'</div><button class="mm-snapshot" data-act="dayLog">'+tile('calendar','brand')+'<span class="mm-grow"><span class="mm-hint">'
    +esc(active===now?t('Сегодня'):labelDate(active))+('</span><strong>'+t('Записи за день')+'</strong></span>')
    +'<span class="mm-cta">'+(counts.get(active)||0)+'</span></button></div>';
}
function home() {
  const day=today();
  const entries=ordered();
  const reading=entries.findLast(([,e])=>e.type==='reading')?.[1];
  const dose=entries.findLast(([,e])=>e.type==='dose')?.[1];
  const recent=entries.slice(-5).reverse();
  return pageHead(journal.preferences.name,weekday(day,'long')+', '+labelDate(day),iconButton('settings',t('Настройки'),'go','settings'))
    +calendar(entries)+('<section class="card"><div class="mm-balance-head"><div class="mm-grow"><span class="mm-hint">'+t('Последнее измерение')+'</span>')
    +(reading?'<div class="mm-value">'+bp(reading)+('</div><p class="mm-hint">'+t('мм рт. ст. ·')+' ')+stamp(localEntry(reading))+'</p>':('<h2 class="mm-card-title">'+t('Добавьте первое измерение')+'</h2>'))
    +'</div>'+tile('heart','brand')+'</div>'+(reading?.pulse?('<p class="mm-hint pressure-space">'+t('Пульс ·')+' ')+reading.pulse+(' '+t('уд/мин')+'</p>'):'')
    +(dose?('<p class="mm-hint pressure-space">'+t('Последний приём ·')+' ')+esc(dose.name)+' · '+esc(dose.dose)+' · '+stamp(localEntry(dose))+'</p>':'')+'</section>'
    +(canEditDiary()?'<div class="mm-actions pressure-space">'+btn(t('Измерение'),'newReading','','primary')+btn(t('Приём лекарства'),'newDose')+'</div>':'')
    +todayDosePlan()
    +section(t('Последние записи'),btn(t('Все'),'openHistory','','ghost sm'))+(recent.length?journalBlock(recent,true):empty(t('Записей пока нет.')));
}
function historyGroups() {
  const days=new Map(), term=query.trim().toLocaleLowerCase(locale);
  for (const item of ordered().reverse()) {
    const [,e]=item, day=entryDay(e);
    if ((filteredDay&&filteredDay!==day)||(filterType&&filterType!==e.type)||(filterTag&&!tagsOf(e).includes(filterTag))) continue;
    if (term&&![e.name,e.dose,e.note,e.type==='reading'?bp(e):'',...tagsOf(e)].some(value=>
      String(value??'').toLocaleLowerCase(locale).includes(term))) continue;
    if (!days.has(day)) days.set(day,[]);
    days.get(day).push(item);
  }
  return days.size?[...days].map(([day,items])=>section(labelDate(day))+journalBlock(items)).join(''):empty(t('Подходящих записей нет.'));
}
function historyPage() {
  const tags=[...new Set(ordered().flatMap(([,entry])=>tagsOf(entry)))].sort((a,b)=>a.localeCompare(b,locale));
  const print=ownJournal()?iconButton('printer',t('Экспорт PDF'),'printReport'):'';
  return pageHead(t('История'),filteredDay?labelDate(filteredDay):t('Измерения и приёмы'),print)
    +'<section class="card mm-form">'+fLabel(t('Поиск'),textField('query',query,('id="pressure-search" type="search" placeholder="'+t('Препарат, метка или заметка')+'"')))
    +'<div class="mm-grid2 pressure-history-filters">'+fLabel(t('Тип'),choose('historyType',typeOptions,filterType,'data-filter="type"'))
    +fLabel(t('Метка'),choose('historyTag',[{id:'',label:t('Все метки'),icon:'tag',color:'violet'},...tags.map(id=>({id,label:id,icon:'tag',color:'violet'}))],filterTag,'data-filter="tag"'))+'</div>'
    +(filteredDay?btn(t('Показать все даты'),'clearDay'):'')+'</section><div id="pressure-history">'+historyGroups()+'</div>';
}
const statColors={upper:'var(--acc)',lower:'var(--blue)',dose:'var(--purple)',pulse:'var(--red)',morning:'var(--acc)',evening:'var(--blue)'};
const statsCards=<?= jsonText(array_map(static fn(array $card): array=>[pressureText($card[0]),$card[1],$card[2]],PRESSURE_STATS_CARDS)) ?>;
const statCard=(title,glyph,color,body)=>'<section class="card pressure-stat-card"><div class="mm-card-head"><h2>'+esc(title)+'</h2>'+tile(glyph,color)+'</div>'+body+'</section>';
const statHint=text=>'<p class="mm-hint pressure-space">'+esc(text)+'</p>';
const average=values=>Math.round(values.reduce((sum,value)=>sum+value,0)/values.length);
const median=values=>{
  const sorted=[...values].sort((a,b)=>a-b), mid=Math.floor(sorted.length/2);
  return sorted.length%2?sorted[mid]:(sorted[mid-1]+sorted[mid])/2;
};
const signedNumber=value=>(value>0?'+':value<0?'−':'')+Math.abs(value).toLocaleString(locale);
const graphNumber=value=>Number(value.toFixed(2));
const chartFigure=(title,body,caption='')=>'<figure class="pressure-space">'+(caption?'<figcaption class="mm-hint">'+esc(caption)+'</figcaption>':'')
  +'<svg class="pressure-trend" viewBox="0 0 382 155" role="group" aria-label="'+esc(title)+'">'+body+'</svg></figure>';
const chartLegend=items=>'<div class="pressure-chart-legend">'+items.map(([text,color,guide])=>'<span><i'
  +(guide?' class="pressure-guide-key"':'')+' style="--series:'+color+'"></i>'+esc(text)+'</span>').join('')+'</div>';
const pressureGuides=[[140,'var(--orange-ink,var(--orange))'],[160,'var(--red-ink,var(--red))']];
const pressureGuideKeys=pressureGuides.map(([value,color])=>[value+(' '+t('мм рт. ст. · ориентир верхнего')),color,true]);
function graphScale(values,{zero=false,guides=[]}={}) {
  const within=[...values,...guides.map(([value])=>value)];
  if(zero)within.push(0);
  const min=within.length?Math.min(...within):0,max=within.length?Math.max(...within):10;
  const step=Math.max(2,Math.ceil((max-min)/40)*5||2);
  const low=Math.floor((min-1)/step)*step, high=Math.ceil((max+1)/step)*step;
  const y=value=>graphNumber(112-99*(value-low)/(high-low));
  const ticks=[high,Math.round((high+low)/2),low].filter(value=>guides.every(([guide])=>Math.abs(y(value)-y(guide))>=13));
  const grid=ticks.map(value=>'<path d="M37 '+y(value)+'H375" stroke="var(--sep)"/><text x="34" y="'+(y(value)+4)+'" text-anchor="end">'+value+'</text>').join('')
    +guides.map(([value,color])=>{
      const position=y(value);
      const label=guides.every(([other])=>other===value||Math.abs(y(other)-position)>=13)
        ?`<text class="pressure-guide-label" style="--guide:${color}" x="34" y="${position+4}" text-anchor="end">${value}</text>`:'';
      return `<path d="M37 ${position}H375" fill="none" stroke="${color}" stroke-width="1.3" stroke-dasharray="5 4"/>${label}`;
    }).join('');
  return {y,grid};
}
function graphSeries(points,x,y,key,color) {
  if(!points.length)return '';
  const coordinates=points.map(point=>x(point)+','+y(point[key])).join(' ');
  return '<polyline fill="none" stroke="'+color+'" stroke-width="1.8" points="'+coordinates+'"/>'
    +points.map(point=>'<circle r="2.8" cx="'+x(point)+'" cy="'+y(point[key])+'" fill="'+color+'" aria-hidden="true"/>').join('');
}
function graphPoint(x,y,action,id,label,note=false,radius=8,focusable=true) {
  return '<circle class="pressure-point'+(note?' pressure-note-point':'')+'" role="button" tabindex="'+(focusable?'0':'-1')+'" aria-label="'+esc(label)
    +'" data-act="'+action+'" data-id="'+esc(id)+'" cx="'+x+'" cy="'+y+'" r="'+radius+'" fill="transparent"><title>'+esc(label)+'</title></circle>';
}
const periodStart=(to=today())=>dayShift(to,1-period);
function graphTime(from,to) {
  const start=new Date(from+'T00:00').getTime()/1000;
  const finish=new Date(dayShift(to,1)+'T00:00').getTime()/1000;
  const x=when=>graphNumber(43+326*(when-start)/(finish-start));
  return {x,caption:'<div class="mm-between mm-hint"><span>'+labelDate(from)+'</span><span>'+labelDate(to)+'</span></div>'};
}
function sampleChart(points,maximum=360) {
  if(points.length<=maximum)return points;
  return Array.from({length:maximum},(_,i)=>points[Math.round(i*(points.length-1)/(maximum-1))]);
}
function pressureTimeline(readings,doses,axis) {
  const points=sampleChart(readings).map(([id,e])=>({...e,id})), dosesByTime=new Map();
  for(const entry of doses) {
    const moment=entry[1].timestamp;
    if(!dosesByTime.has(moment))dosesByTime.set(moment,[]);
    dosesByTime.get(moment).push(entry);
  }
  const doseMarks=[...dosesByTime].map(([timestamp,items])=>({timestamp,items}));
  const pressure=graphScale(points.flatMap(e=>[e.systolic,e.diastolic]),{guides:points.length?pressureGuides:[]});
  const x=e=>axis.x(e.timestamp);
  const body=pressure.grid+graphSeries(points,x,pressure.y,'systolic',statColors.upper)+graphSeries(points,x,pressure.y,'diastolic',statColors.lower)
    +points.map(e=>{
      const label=stamp(localEntry(e))+' · '+bp(e)+(e.note?' · '+e.note:'');
      return graphPoint(x(e),pressure.y(e.diastolic),'record',e.id,label,false,8,false)
        +graphPoint(x(e),pressure.y(e.systolic),'record',e.id,label,Boolean(e.note));
    }).join('')
    +(doseMarks.length?'<path d="M37 134H375" stroke="var(--sep)"/>'+sampleChart(doseMarks).map(({timestamp,items})=>{
      const at=axis.x(timestamp), y=134;
      const label=stamp(localEntry(items[0][1]))+' · '+items.map(([,e])=>e.name+' '+e.dose).join(', ');
      return '<rect x="'+(at-3)+'" y="'+(y-3)+'" width="6" height="6" rx="1" fill="'+statColors.dose+'"/>'
        +graphPoint(at,y,'timelineDose',String(timestamp),label,items.some(([,e])=>e.note),9);
    }).join(''):'');
  const pressureSummary=readings.length?statHint((t('Среднее за период ·')+' ')+average(readings.map(([,e])=>e.systolic))+'/'+average(readings.map(([,e])=>e.diastolic))
    +' '+t('мм рт. ст.')+' · '+measurementCount(readings.length)):'';
  return statCard(...statsCards.pressure,pressureSummary
      +(points.length||doseMarks.length?chartFigure(t('График давления и приёмов'),body,t('Нажмите на точку, чтобы открыть запись. Кольцом отмечены записи с заметкой.'))
      +axis.caption+chartLegend([[t('Верхнее'),statColors.upper],[t('Нижнее'),statColors.lower],[t('Приём'),statColors.dose],...(points.length?pressureGuideKeys:[])])
      +(readings.length>points.length||doseMarks.length>360?statHint(t('При большом числе записей график показывает выборку.')):'')
      :statHint(t('За период записей пока нет.'))));
}
function pulseTimeline(readings,axis) {
  const x=e=>axis.x(e.timestamp);
  const pulseReadings=readings.filter(([,e])=>e.pulse!==null);
  const pulsePoints=sampleChart(pulseReadings).map(([id,e])=>({...e,id}));
  const pulse=graphScale(pulsePoints.map(e=>e.pulse));
  const pulseBody=pulse.grid+graphSeries(pulsePoints,x,pulse.y,'pulse',statColors.pulse)
    +pulsePoints.map(e=>graphPoint(x(e),pulse.y(e.pulse),'record',e.id,stamp(localEntry(e))+(' '+t('· Пульс')+' ')+e.pulse+(' '+t('уд/мин'))+(e.note?' · '+e.note:''),Boolean(e.note))).join('');
  return statCard(...statsCards.pulse,pulsePoints.length?statHint(t('Среднее ·')+' '+average(pulseReadings.map(([,e])=>e.pulse))+' '+t('уд/мин')+' · '+measurementCount(pulseReadings.length))
      +chartFigure(t('График пульса'),pulseBody)+axis.caption+(pulseReadings.length>pulsePoints.length?statHint(t('На графике показана выборка записей.')):'')
      :statHint(t('За период пульс не записывали.')));
}
function readingSlot(entry) {
  const markers=tagsOf(entry).map(tag=>tag.toLocaleLowerCase(locale));
  const morning=['утро','morning','rīts'].some(tag=>markers.includes(tag));
  const evening=['вечер','evening','vakars'].some(tag=>markers.includes(tag));
  if(morning!==evening)return morning?'morning':'evening';
  const recorded=entry.at?.slice(11,13)??localEntry(entry).slice(11,13);
  const hour=Number(recorded);
  return hour>=4&&hour<12?'morning':hour>=16&&hour<24?'evening':'';
}
function observationDays(entries) {
  const days=new Map();
  for(const [,entry] of entries) {
    const day=entryDay(entry);
    if(!days.has(day))days.set(day,{morning:[],evening:[],other:[],doses:[]});
    const group=days.get(day);
    if(entry.type==='dose')group.doses.push(entry);
    else group[readingSlot(entry)||'other'].push(entry);
  }
  return days;
}
function morningEvening(days,axis) {
  const channels=[['morning',t('Утро')],['evening',t('Вечер')]];
  const controls='<div class="pressure-space">'+seg([['systolic',t('Верхнее')],['diastolic',t('Нижнее')]],routineMetric,'routineMetric')+'</div>';
  const help=('<details class="pressure-routine-info"><summary>'+t('Какие замеры входят в график?')+'</summary>')
    +('<p>'+t('Утренние — с 04:00 до 11:59, вечерние — с 16:00 до 23:59 по времени записи. Метки «утро» и «вечер» позволяют указать группу вручную.')+'</p></details>');
  const observed=[...days].filter(([,group])=>group.morning.length||group.evening.length);
  if(!observed.length) return statCard(...statsCards.morningEvening,controls+statHint(t('Утренних и вечерних замеров за период пока нет.'))+help);

  const requested=observed.findIndex(([day])=>day===routineDay);
  const index=requested>=0?requested:observed.length-1;
  const [selected,group]=observed[index];
  const series=channels.map(([slot,label])=>{
    const points=observed.filter(([,readings])=>readings[slot].length).map(([day,readings])=>({
      day,value:average(readings[slot].map(e=>e[routineMetric])),count:readings[slot].length,
    }));
    return {slot,label,points};
  });
  const guides=routineMetric==='systolic'?pressureGuides:[];
  const values=series.flatMap(({points})=>points.map(point=>point.value));
  const {grid,y}=graphScale(values,{guides});
  const x=point=>axis.x(new Date(point.day+'T12:00').getTime()/1000);
  const selectedX=x({day:selected});
  const draw=series.map(({slot,label,points})=>{
    const segments=[];
    for (const point of points) {
      if (segments.at(-1)?.at(-1).day!==dayShift(point.day,-1)) segments.push([]);
      segments.at(-1).push(point);
    }
    const lines=segments.map(segment=>graphSeries(segment,x,y,'value',statColors[slot])).join('');
    return lines+points.map(point=>{
      const position=x(point), level=y(point.value);
      const mark=point.day===selected?`<circle cx="${position}" cy="${level}" r="5" fill="none" stroke="${statColors[slot]}" stroke-width="1.5" aria-hidden="true"/>`:'';
      return mark+graphPoint(position,level,'selectRoutineDay',point.day,label+' · '+labelDate(point.day)+' · '+point.value+' '+t('мм рт. ст.')+' · '+measurementCount(point.count));
    }).join('');
  }).join('');
  const summary=series.map(({label,points})=>'<div><span class="mm-hint">'+label+' · '+daysFormat.format(points.length)+'</span><strong>'
    +(points.length?average(points.map(point=>point.value))+(' '+t('мм рт. ст.')):'—')+'</strong></div>').join('');
  const readout=channels.map(([slot,label])=>{
    const readings=group[slot];
    return '<div><span class="mm-hint">'+label+'</span><strong>'
      +(readings.length?average(readings.map(entry=>entry[routineMetric]))+(' '+t('мм рт. ст.')):t('Нет замеров'))+'</strong>'
      +(readings.length?'<span class="mm-hint">'+measurementCount(readings.length)+'</span>':'')+'</div>';
  }).join('');
  const dayButton=(step,glyph,label,day)=>`<button type="button" class="iconbtn" data-act="selectRoutineDay" data-step="${step}"
    data-id="${day||''}" aria-label="${label}"${day?'':' disabled'}>${icon(glyph)}</button>`;
  const dateNav=dayButton('previous','back',t('Предыдущий день с замерами'),observed[index-1]?.[0])
    +'<h3 id="pressure-routine-date" tabindex="-1">'+labelDate(selected)+'</h3>'
    +dayButton('next','next',t('Следующий день с замерами'),observed[index+1]?.[0]);
  return statCard(...statsCards.morningEvening,controls+statHint(t('Средние значения за выбранный период'))
    +'<div class="mm-grid2 pressure-space pressure-stat-values">'+summary+'</div>'
    +chartLegend(channels.map(([slot,label])=>[label,statColors[slot]]))
    +chartFigure(t('Сравнение утренних и вечерних замеров'),grid+`<path d="M${selectedX} 13V112" stroke="var(--label-3)" aria-hidden="true"/>`+draw,
      t('Каждая точка показывает среднее за утро или вечер одного дня. Нажмите на точку, чтобы посмотреть этот день.'))
    +axis.caption+(guides.length?chartLegend(pressureGuideKeys):'')
    +'<section class="pressure-routine-day" aria-labelledby="pressure-routine-date"><div class="mm-between">'+dateNav+'</div>'
    +'<div class="mm-grid2 pressure-stat-values">'+readout+'</div>'+btn(t('Записи за день'),'openStatDay',selected,'ghost sm')+'</section>'+help);
}
function observationCalendar(days) {
  const start=periodStart(), end=today(), padding=(dateObject(start).getUTCDay()+6)%7;
  const cells=Array.from({length:period},(_,index)=>{
    const day=dayShift(start,index), group=days.get(day);
    const markers=[['morning',t('утро')],['evening',t('вечер')],['other',t('другие замеры')],['doses',t('приёмы')]];
    const detail=markers.map(([key,label])=>label+' '+(group?.[key].length||0)).join(' · ');
    return '<button class="pressure-calendar-day" data-act="openStatDay" data-id="'+day+'" aria-label="'+esc(labelDate(day)+' · '+detail)+'">'
      +'<span>'+Number(day.slice(8))+'</span><span class="pressure-calendar-dots" aria-hidden="true">'
      +markers.map(([key])=>'<i data-kind="'+key+'"'+(group?.[key].length?' class="on"':'')+'></i>').join('')+'</span></button>';
  }).join('');
  const morning=[...days.values()].filter(group=>group.morning.length).length, evening=[...days.values()].filter(group=>group.evening.length).length;
  const coverage=t('Утро')+' · '+morning+' '+t('из')+' '+daysFormat.format(period)+' · '+t('Вечер')+' · '+evening+' '+t('из')+' '+daysFormat.format(period);
  return statCard(...statsCards.calendar,statHint(coverage)
    +'<div class="mm-between mm-hint pressure-space"><span>'+labelDate(start)+'</span><span>'+labelDate(end)+'</span></div>'
    +('<div class="pressure-stat-calendar" aria-label="'+t('Дни выбранного периода')+'">')
    +[t('Пн'),t('Вт'),t('Ср'),t('Чт'),t('Пт'),t('Сб'),t('Вс')].map(day=>'<span class="mm-hint">'+day+'</span>').join('')
    +'<span aria-hidden="true"></span>'.repeat(padding)+cells+'</div>'
    +chartLegend([[t('Утро'),statColors.morning],[t('Вечер'),statColors.evening],[t('Другой замер'),'var(--orange)'],[t('Приём'),statColors.dose]]));
}
function aroundDose(entries,item,index=entries.findIndex(entry=>entry[0]===item[0])) {
  const [,dose]=item;
  const overlaps=[], sameMinute=[];
  let before=null,after=null;
  if(index<0)return {before,after,overlaps,sameMinute};
  const limit=windowHours*3600, minute=Math.floor(dose.timestamp/60);
  for(let i=index-1;i>=0;i--) {
    const other=entries[i][1], seconds=dose.timestamp-other.timestamp;
    if(seconds>limit||(before&&other.timestamp<before.timestamp))break;
    if(other.type==='dose')overlaps.push(other);
    else if(Math.floor(other.timestamp/60)===minute)sameMinute.push(other);
    else if(!before)before=other;
  }
  for(let i=index+1;i<entries.length;i++) {
    const other=entries[i][1], seconds=other.timestamp-dose.timestamp;
    if(seconds>limit||(after&&other.timestamp>after.timestamp))break;
    if(other.type==='dose')overlaps.push(other);
    else if(Math.floor(other.timestamp/60)===minute)sameMinute.push(other);
    else if(!after)after=other;
  }
  return {before,after,overlaps,sameMinute};
}
function overlapText(dose,overlaps) {
  if(!overlaps.length)return '';
  const names=[...new Set(overlaps.map(entry=>entry.name+' · '+entry.dose))];
  const label=overlaps.every(entry=>entry.timestamp===dose.timestamp)?t('Записаны в то же время'):t('Другие приёмы рядом с замерами');
  return label+' · '+names.join(', ');
}
function pairCell(label,reading,dose) {
  return '<div><span class="mm-hint">'+label+'</span>'+(reading?'<strong>'+bp(reading)+'</strong><span class="mm-hint">'
    +stamp(localEntry(reading))+' · '+Math.abs(Math.floor(reading.timestamp/60)-Math.floor(dose.timestamp/60))+(' '+t('мин')+'</span>')
    :('<span class="mm-hint">'+t('Нет замера за')+' ')+windowHours+(' '+t('ч')+'</span>'))+'</div>';
}
const validPair=pair=>pair.before&&pair.after&&!pair.overlaps.length;
function pairNotes(dose,{sameMinute,overlaps}) {
  return (sameMinute.length?statHint((t('Замер в минуту приёма ·')+' ')+sameMinute.map(bp).join(', ')+t('. Порядок записей неясен.')):'')
    +(overlaps.length?statHint(overlapText(dose,overlaps)):'');
}
function doseCoverage(pairs) {
  const groups=new Map();
  for (const pair of pairs) {
    const dose=pair.item[1], key=JSON.stringify([medicineKey(dose),dose.dose]);
    if (!groups.has(key)) groups.set(key,{name:medicineName(dose),dose:dose.dose,total:0,usable:0,missingBefore:0,missingAfter:0,sameMinute:0,overlap:0});
    const count=groups.get(key);
    count.total++;
    if (validPair(pair)) count.usable++;
    if (!pair.before) count.missingBefore++;
    if (!pair.after) count.missingAfter++;
    if (pair.sameMinute.length) count.sameMinute++;
    if (pair.before&&pair.after&&pair.overlaps.length) count.overlap++;
  }
  return '<div class="pressure-dose-coverage">'+[...groups.values()].map(({name,dose,total,usable,missingBefore,missingAfter,sameMinute,overlap})=>
    '<div><strong>'+esc(name)+' · '+esc(dose)+('</strong><span class="mm-hint">'+t('Пар для графика ·')+' ')+usable+(' '+t('из')+' ')+total+'</span>'
    +[[missingAfter,t('Без замера после')],[missingBefore,t('Без замера до')],[sameMinute,t('Замер в минуту приёма')],[overlap,t('Другой приём между замерами')]]
      .filter(([count])=>count).map(([count,label])=>'<span class="mm-hint">'+label+' · '+count+'</span>').join('')+'</div>').join('')+'</div>';
}
let doseChartView='levels';
function doseLevelsChart(pairs) {
  const beforeX=75, afterX=337;
  const sample=sampleChart(pairs,60), opacity=pairs.length>6?.35:.8;
  const {grid,y}=graphScale(sample.flatMap(({before,after})=>[before.systolic,before.diastolic,after.systolic,after.diastolic]),{guides:pressureGuides});
  const data=sample.map(({item,before,after})=>{
    const lines=[['systolic',statColors.upper],['diastolic',statColors.lower]].map(([key,color])=>
      '<path d="M'+beforeX+' '+y(before[key])+'L'+afterX+' '+y(after[key])+'" stroke="'+color+'" stroke-width="1.7"/>'
      +'<circle cx="'+beforeX+'" cy="'+y(before[key])+'" r="3" fill="'+color+'"/>'
      +'<circle cx="'+afterX+'" cy="'+y(after[key])+'" r="3" fill="'+color+'"/>').join('');
    return '<g opacity="'+opacity+'" aria-hidden="true">'+lines+'</g>'
      +graphPoint(afterX,y(after.systolic),'record',item[0],stamp(localEntry(item[1]))+' · '+bp(before)+' → '+bp(after));
  }).join('');
  return chartFigure(t('Давление до и после приёма'),grid+data
    +'<text x="'+beforeX+('" y="137" text-anchor="middle">'+t('До приёма')+'</text><text x="')+afterX+('" y="137" text-anchor="middle">'+t('После приёма')+'</text>'),
    t('Линия соединяет два замера одного приёма. Точное время видно в списке ниже.'))
    +chartLegend([[t('Верхнее'),statColors.upper],[t('Нижнее'),statColors.lower],...pressureGuideKeys])
    +(sample.length<pairs.length?statHint((t('На графике показаны 60 пар из')+' ')+pairs.length+'.'):'');
}
function doseDeltaChart(pairs) {
  if(!pairs.length)return '';
  const points=pairs.map(({item,before,after})=>({id:item[0],dose:item[1],upper:after.systolic-before.systolic,
    lower:after.diastolic-before.diastolic,minutes:(after.timestamp-item[1].timestamp)/60}));
  const {grid,y}=graphScale(points.flatMap(point=>[point.upper,point.lower]),{zero:true});
  const x=point=>graphNumber(43+326*point.minutes/(windowHours*60));
  const marks=sampleChart(points).map(point=>{
    const at=x(point), upper=y(point.upper), lower=y(point.lower);
    const label=stamp(localEntry(point.dose))+' · '+Math.round(point.minutes)
      +(' '+t('мин · верхнее')+' ')+signedNumber(point.upper)+(' '+t('· нижнее')+' ')+signedNumber(point.lower);
    return '<circle r="3" cx="'+at+'" cy="'+upper+'" fill="'+statColors.upper+'"/>'
      +'<circle r="3" cx="'+at+'" cy="'+lower+'" fill="'+statColors.lower+'"/>'
      +graphPoint(at,lower,'record',point.id,label,false,8,false)+graphPoint(at,upper,'record',point.id,label);
  }).join('');
  return ('<div class="mm-grid2 pressure-space pressure-stat-values"><div><span class="mm-hint">'+t('Медиана · верхнее')+'</span><strong>')+signedNumber(median(points.map(p=>p.upper)))+(' '+t('мм рт. ст.')+'</strong></div>')
    +('<div><span class="mm-hint">'+t('Медиана · нижнее')+'</span><strong>')+signedNumber(median(points.map(p=>p.lower)))+(' '+t('мм рт. ст.')+'</strong></div></div>')
    +chartFigure(t('Изменение давления относительно замера до приёма'),
      grid+'<path d="M37 '+y(0)+'H375" stroke="var(--label-2)" stroke-dasharray="3 3"/>'+marks,
      t('По горизонтали — минуты после приёма, по вертикали — разница с замером до приёма.'))
    +('<div class="mm-between mm-hint"><span>'+t('0 мин')+'</span><span>')+windowHours*60+(' '+t('мин после приёма')+'</span></div>')
    +chartLegend([[t('Верхнее'),statColors.upper],[t('Нижнее'),statColors.lower]])
    +(points.length>360?statHint(t('На графике показана равномерная выборка точек. Медиана рассчитана по всем подходящим парам.')):'');
}
function comparisonCards(items,options={}) {
  if (!items.length) return '';
  const all=options.all||ordered();
  const positions=new Map(all.map(([id],index)=>[id,index]));
  const pairs=items.map(item=>({item,...aroundDose(all,item,positions.get(item[0]))}));
  const usable=pairs.filter(validPair);
  const chart=options.chart&&usable.length
    ?'<div class="pressure-space">'+seg([['levels',t('До и после')],['delta',t('Разница')]],doseChartView,'doseChartView')+'</div>'
      +(doseChartView==='levels'?doseLevelsChart(usable):doseDeltaChart(usable))
    :options.stats?statHint(usable.length?t('Выберите препарат и дозу, чтобы увидеть график.'):t('Для графика нужна пара замеров до и после без другого записанного приёма между ними.')) : '';
  return doseCoverage(pairs)+chart
    +'<details class="pressure-pair-details"'+(options.open?' open':'')+('><summary>'+t('Посмотреть замеры по приёмам')+'</summary>')
      +pairs.slice().reverse().map(pair=>{
        const {item,before,after}=pair;
        return '<div class="pressure-compare"><button class="mm-between pressure-link" data-act="record" data-id="'+esc(item[0])+'"><strong>'+esc(item[1].name)
        +'</strong><span class="mm-hint">'+esc(item[1].dose)+' · '+stamp(localEntry(item[1]))+'</span></button><div class="mm-grid2 pressure-space pressure-pair-values">'
        +pairCell(t('До приёма'),before,item[1])+pairCell(t('После приёма'),after,item[1])+'</div>'
        +pairNotes(item[1],pair)+'</div>';
      }).join('')+'</details>';
}

const catalog=()=>journal.medicines||{};
const medicineKey=entry=>entry.medicineId||'historic:'+entry.name;
const medicineName=entry=>catalog()[entry.medicineId]?.name||entry.name;
const medicineList=()=>Object.entries(catalog()).sort(([,a],[,b])=>a.name.localeCompare(b.name,locale));
const medicineOptions=items=>[{id:'',label:t('Все препараты'),icon:'pill',color:'violet'},
  ...[...new Map(items.map(([,e])=>[medicineKey(e),medicineName(e)]))].sort((a,b)=>a[1].localeCompare(b[1],locale))
    .map(([id,label])=>({id,label,icon:'pill',color:'violet'}))];
function doseComparisonCard(doses,all) {
  const choices=medicineOptions(doses);
  if (!choices.some(option=>option.id===medicine)) medicine=choices.length===2?choices[1].id:'';
  const medicineDoses=medicine?doses.filter(([,entry])=>medicineKey(entry)===medicine):doses;
  const doseChoices=[{id:'',label:t('Все дозы'),icon:'pill',color:'violet'},...[...new Set((medicine?medicineDoses:[]).map(([,entry])=>entry.dose))]
    .sort((a,b)=>a.localeCompare(b,locale,{numeric:true})).map(id=>({id,label:id,icon:'pill',color:'violet'}))];
  if (!doseChoices.some(option=>option.id===selectedDose)) selectedDose=medicine&&doseChoices.length===2?doseChoices[1].id:'';
  const filtered=medicine&&selectedDose?medicineDoses.filter(([,entry])=>entry.dose===selectedDose):medicineDoses;
  const showChart=Boolean(medicine&&selectedDose);
  const comparison=doses.length?
    '<div class="mm-form mm-grid2 pressure-space">'+fLabel(t('Препарат'),choose('medicine',choices,medicine,'data-filter="medicine"'))
      +(medicine?fLabel(t('Доза'),choose('compareDose',doseChoices,selectedDose,'data-filter="dose"')):'')
      +fLabel(t('Окно сравнения'),choose('hours',windowOptions,String(windowHours),'data-filter="window"'))+'</div>'
      +comparisonCards(filtered,{all,chart:showChart,stats:true})
    :statHint(t('За период приёмы лекарств не записывали.'));
  return statCard(...statsCards.comparison,statHint(t('График показывает изменения между замерами. По ним нельзя определить, чем вызвано изменение.'))+comparison);
}
let usageMedicine=null, usageMetric='count';
const doseUnits=new Map([
  ...['таб','таблетка','таблетки','таблеток','tab','tablet','tablets','tabl','tablete','tabletes','tablešu'].map(unit=>[unit,'таб.']),
  ...['капс','капсула','капсулы','капсул','cap','caps','capsule','capsules','kaps','kapsula','kapsulas','kapsulu'].map(unit=>[unit,'капс.']),
  ...['кап','капля','капли','капель','drop','drops','pil','piliens','pilieni','pilienu'].map(unit=>[unit,'кап.']),
  ['мг','мг'],['mg','мг'],['г','г'],['g','г'],['мкг','мкг'],['mcg','мкг'],['µg','мкг'],['μg','мкг'],['ug','мкг'],['мл','мл'],['ml','мл']
]);
function parseDoseAmount(dose) {
  const value=dose.trim().toLowerCase().match(/^(\d{1,6}(?:[.,]\d{1,3})?|1\/2|1\/4|3\/4|[½¼¾])\s*(\p{L}+)\.?$/u);
  if(!value)return null;
  const [,raw,unitText]=value;
  const unit=doseUnits.get(unitText);
  const amount=({'½':0.5,'1/2':0.5,'¼':0.25,'1/4':0.25,'¾':0.75,'3/4':0.75})[raw]??Number(raw.replace(',','.'));
  return unit&&amount>0?{amount,unit}:null;
}
function doseAmountSeries(items) {
  const parsed=items.map(([,entry])=>parseDoseAmount(entry.dose));
  const unit=parsed[0]?.unit;
  if(!unit||!parsed.every(dose=>dose?.unit===unit))return null;
  return {unit,values:new Map(items.map(([id],index)=>[id,parsed[index].amount]))};
}
function doseUsageBuckets(items,from,to,perBucket,amounts) {
  const days=new Map();
  for(const [id,entry] of items) {
    const day=entryDay(entry);
    days.set(day,(days.get(day)||0)+(amounts?.get(id)??1));
  }
  const buckets=[];
  for(let first=from;first<=to;first=dayShift(first,perBucket)) {
    const end=dayShift(first,perBucket-1);
    const last=end>to?to:end;
    let value=0;
    for(let day=first;day<=last;day=dayShift(day,1))value+=days.get(day)||0;
    buckets.push({first,last,value});
  }
  return buckets;
}
const doseUsageNumber=new Intl.NumberFormat(locale,{maximumFractionDigits:3});
const doseUsageRange=(first,last)=>first===last?labelDate(first):labelDate(first)+' – '+labelDate(last);
function doseUsageCard(doses,from,to) {
  const choices=medicineOptions(doses);
  if(!choices.some(option=>option.id===usageMedicine))usageMedicine=choices.length===2?choices[1].id:'';
  const items=usageMedicine?doses.filter(([,entry])=>medicineKey(entry)===usageMedicine):doses;
  if(!items.length)return statCard(...statsCards.doseUsage,statHint(t('Нет записей о приёме')));

  const series=usageMedicine?doseAmountSeries(items):null;
  const inUnits=usageMetric==='amount'&&series!==null;
  const perBucket=period>21?7:1;
  const buckets=doseUsageBuckets(items,from,to,perBucket,inUnits?series.values:null);
  const max=Math.max(...buckets.map(bucket=>bucket.value));
  const total=buckets.reduce((sum,bucket)=>sum+bucket.value,0);
  const label=t(inUnits?'Количество лекарства':'Записано приёмов');
  const format=value=>doseUsageNumber.format(value)+(inUnits?' '+t(series.unit):'');
  const bars=buckets.map(({first,last,value})=>{
    const range=doseUsageRange(first,last);
    return `<button type="button" aria-label="${esc(range+' · '+format(value))}" title="${esc(range+' · '+format(value))}"
      data-act="doseUsageRange" data-id="${first}|${last}"${value?'':' disabled'}>
      <span class="pressure-usage-bar" style="--bar-height:${graphNumber(100*value/max)}%" aria-hidden="true"></span></button>`;
  }).join('');
  const body='<div class="pressure-space">'+fLabel(t('Препарат'),choose('usageMedicine',choices,usageMedicine,'data-filter="usageMedicine"'))+'</div>'
    +(series?'<div class="pressure-space">'+seg([['count',t('Приёмы')],['amount',t('Количество')]],inUnits?'amount':'count','usageMetric')+'</div>'
      :statHint(t('Количество доступно для одного препарата, если все дозы указаны в одной единице.')))
    +`<figure class="pressure-space"><figcaption class="mm-between"><strong>${esc(label+' · '+format(total))}</strong>
      <span class="mm-hint">${t(perBucket===1?'По дням':'По 7 дней')}</span></figcaption>
      <div class="pressure-usage-bars" role="group" aria-label="${esc(label)}">${bars}</div>
      <div class="pressure-usage-axis"><span>${labelDate(from)}</span><span>${labelDate(to)}</span></div></figure>`
    +statHint(t('Нажмите на столбец, чтобы увидеть записи.'));
  return statCard(...statsCards.doseUsage,body);
}
function statsPage() {
  const head=pageHead(t('Статистика'),t('Измерения и фактические приёмы'),ownJournal()?iconButton('settings',t('Настроить статистику'),'statsPreferences'):'');
  const enabled=new Set(journal.preferences.statsCards ?? Object.keys(statsCards));
  if (!enabled.size) return head+empty(t('Все блоки статистики скрыты.'));

  const all=ordered(), to=today(), from=periodStart(to);
  const axis=graphTime(from,to);
  const entries=all.filter(([,entry])=>{const day=entryDay(entry);return day>=from&&day<=to;});
  const readings=entries.filter(([,entry])=>entry.type==='reading'), doses=entries.filter(([,entry])=>entry.type==='dose');
  const days=enabled.has('morningEvening')||enabled.has('calendar')?observationDays(entries):null;
  return head
    +('<div class="pressure-periods" role="group" aria-label="'+t('Период статистики')+'">')+seg(periodOptions,String(period),'period')+'</div>'
    +(enabled.has('morningEvening')?morningEvening(days,axis):'')
    +(enabled.has('pressure')?pressureTimeline(readings,doses,axis):'')
    +(enabled.has('pulse')?pulseTimeline(readings,axis):'')
    +(enabled.has('comparison')?doseComparisonCard(doses,all):'')
    +(enabled.has('doseUsage')?doseUsageCard(doses,from,to):'')
    +(enabled.has('calendar')?observationCalendar(days):'');
}
function medicineSubtitle(item) {
  return item.usualDose?(t('Обычная доза ·')+' ')+item.usualDose:t('Доза задаётся при записи');
}
const dosePeriods=[['morning',t('Утро')],['day',t('День')],['evening',t('Вечер')]];
const dosePeriodLabel=id=>dosePeriods.find(period=>period[0]===id)?.[1]||'';
const dosePlanCount=(done,total)=>t('{done} из {total} отмечено').replace('{done}',done).replace('{total}',total);
function todayDosePlan() {
  const plan=journal.dosePlan;
  if(!plan?.enabled)return '';
  const slots=Object.entries(plan.slots);
  const groups=dosePeriods.map(([period,label])=>{
    const items=slots.filter(([,slot])=>slot.period===period).map(([id,slot])=>{
      const entryId=plan.today[id], entry=journal.entries[entryId];
      const status=entry?entry.dose+' · '+time(localEntry(entry)):slot.dose+' · '+t('Не отмечено');
      const summary=row(entry?'checkCircle':'pill',entry?'brand':'violet',catalog()[slot.medicineId].name,status,
        entry?'record':'',entryId);
      const action=entry
        ?(entry.planSlot===id?btn(t('Отменить отметку'),'undoPlanDose',id,'ghost sm'):'')
        :btn(t('Отметить приём'),'markPlanDose',id);
      return '<div class="pressure-medicine">'+summary+action+'</div>';
    });
    return items.length?'<div class="pressure-plan-group"><h3>'+esc(label)+'</h3>'+block(items)+'</div>':'';
  });
  return '<section class="card pressure-space pressure-dose-plan"><div class="mm-card-head"><h2>'+t('Лекарства сегодня')+'</h2>'
    +tile('pill','violet')+'</div><p class="mm-hint" role="status">'+esc(dosePlanCount(Object.keys(plan.today).length,slots.length))+'</p>'
    +groups.join('')+'</section>';
}
function dosePlanWeek() {
  if(!journal.dosePlan?.enabled)return '';
  const week=Object.entries(journal.dosePlan.week).sort(([a],[b])=>catalog()[a].name.localeCompare(catalog()[b].name,locale));
  return week.length?section(t('За последние 7 дней'))+block(week.map(([id,item])=>
    row('pill','violet',catalog()[id].name,dosePlanCount(item.done,item.total)))):'';
}
function dosePlanSettings() {
  const plan=journal.dosePlan;
  if(!plan)return;
  const slots=Object.entries(plan.slots);
  const repeated=new Set(slots.map(([,slot])=>slot.medicineId)).size<slots.length;
  const rows=dosePeriods.flatMap(([period])=>slots.filter(([,slot])=>slot.period===period).map(([id,slot])=>
    row('pill','violet',catalog()[slot.medicineId].name,dosePeriodLabel(slot.period)+' · '+slot.dose,'dosePlanForm',id)));
  const available=medicineList().some(([,item])=>!item.archived);
  showDialog(t('План приёма лекарств'),'<div class="mm-form">'
    +(slots.length?block(rows):empty(t('В плане пока нет приёмов.')))
    +(repeated?'<p class="mm-hint">'+t('Если приёмов одного препарата несколько, ручная запись засчитывается по времени: утро — до 12:00, день — до 17:00, затем вечер.')+'</p>':'')
    +(available?btn(t('Добавить приём в план'),'dosePlanForm','','primary')
      :btn(t('Добавить препарат'),'medicineEdit','','primary'))
    +(slots.length?btn(plan.enabled?t('Приостановить план'):t('Включить план'),'toggleDosePlan','','ghost'):'')
    +'</div>');
}
function dosePlanForm(id='') {
  const slot=journal.dosePlan?.slots[id]||{};
  const medicines=medicineList().filter(([,item])=>!item.archived)
    .map(([id,item])=>({id,label:item.name,icon:'pill',color:'violet'}));
  if(!medicines.length)return;
  let selected=slot.medicineId||medicines[0].id;
  form(id?t('План приёма лекарств'):t('Добавить приём в план'),'planSave',id,
    fLabel(t('Препарат'),choose('medicineId',medicines,selected))
    +fLabel(t('Время дня'),choose('period',dosePeriods.map(([id,label])=>({id,label})),slot.period))
    +fLabel(t('Доза по плану'),textField('dose',slot.dose||catalog()[selected].usualDose,'required maxlength="60"')),
    t('Сохранить'),id?btn(t('Удалить из плана'),'askRemovePlanDose',id,'danger'):'');
  const fields=dialog.querySelector('form').elements;
  fields.medicineId.addEventListener('change',()=>{
    if(fields.medicineId.value===selected)return;
    selected=fields.medicineId.value;
    fields.dose.value=catalog()[selected].usualDose;
  });
}
async function mutateDosePlan(action,id='',extra={}) {
  requestBusy=true;
  try {
    const result=await call('change',{action,id,version:journal.version,day:journal.dosePlan.day,...extra});
    accept(result);
    render();
    if(action==='planToggle')dosePlanSettings();
    const marked=result.savedFollowUpAt
      ?t('Замер запланирован ·')+' '+stamp(localDateTime(new Date(result.savedFollowUpAt*1000)))
      :t('Приём отмечен');
    showToast(action==='planMark'?marked:action==='planUndo'?t('Отметка отменена'):t('Сохранено'));
  } catch(issue) {
    showToast(issue.message);
  } finally {requestBusy=false;}
}
function medicinesPage() {
  const active=medicineList().filter(([,item])=>!item.archived);
  const archived=medicineList().filter(([,item])=>item.archived);
  return pageHead(t('Лекарства'),t('Справочник препаратов'),ownJournal()?iconButton('plus',t('Добавить препарат'),'medicineEdit'):'')
    +todayDosePlan()+dosePlanWeek()
    +(active.length?'<div class="mm-block">'+active.map(([id,item])=>'<div class="pressure-medicine">'
      +row('pill','violet',item.name,medicineSubtitle(item),'medicineDetails',id,'','',null,item.comment)
      +(canEditDiary()?'<button type="button" class="btn tinted sm" data-act="quickDose" data-id="'+esc(id)+'" aria-label="'+esc((t('Записать приём:')+' ')+item.name)+('">'+t('Приём')+'</button>'):'')+'</div>').join('')+'</div>'
      :ownJournal()?('<div class="card mm-form"><p>'+t('Добавьте препарат, чтобы записывать приём из списка.')+'</p>')+btn(t('Добавить препарат'),'medicineEdit','','primary')+'</div>':empty(t('Справочник пока пуст.')))
    +(archived.length?section(t('Архив'))+block(archived.map(([id,item])=>row('pill','violet',item.name,medicineSubtitle(item),'medicineDetails',id,'','',null,item.comment))):'')
    +(journal.dosePlan?'<div class="pressure-space">'+block([row('calendar','sky',t('План приёма лекарств'),
      journal.dosePlan.enabled?t('План включён'):t('План выключен'),'dosePlanSettings')])+'</div>':'');
}
function medicineForm(id='',logAfter=false) {
  const item=catalog()[id]||{};
  form(id?t('Редактировать препарат'):t('Добавить препарат'),'medicine',id,
    textField('logAfter',logAfter?'1':'','type="hidden"')
    +fLabel(t('Название препарата'),textField('name',item.name,'required maxlength="100"'))
    +fLabel(t('Обычная доза (по желанию)'),textField('usualDose',item.usualDose,('maxlength="60" placeholder="'+t('Например, 5 мг')+'"')))
    +fLabel(t('Комментарий к препарату'),'<textarea class="field" name="comment" maxlength="500" rows="3">'+esc(item.comment)+'</textarea>')
    +('<p class="mm-hint">'+t('Укажите свою обычную дозу только если хотите подставлять её в форму. При каждом приёме её можно исправить.')+'</p>'));
}
function pickDose() {
  const active=medicineList().filter(([,item])=>!item.archived);
  if (active.length===1) {entryForm('dose','',active[0][0]);return;}
  if (!active.length) {if(ownJournal())medicineForm('',true);else entryForm('dose');return;}
  showDialog(t('Выберите препарат'),block(active.map(([id,item])=>row('pill','violet',item.name,medicineSubtitle(item),'quickDose',id)))
    +(ownJournal()?'<div class="pressure-space">'+btn(t('Добавить препарат'),'newMedicineForDose')+'</div>':''));
}
function medicineDetails(id) {
  const item=catalog()[id];
  if (!item) return;
  const doses=ordered().filter(([,e])=>e.type==='dose'&&medicineKey(e)===id&&inPeriod(e));
  showDialog(item.name,'<div class="mm-form"><div class="card"><p class="mm-hint">'+esc(medicineSubtitle(item))+'</p>'
    +medicineComment(item)
    +('<p class="mm-hint">'+t('Приёмов за')+' ')+period+(' '+t('дн. ·')+' ')+doses.length+'</p>'+comparisonCards(doses,{open:true})+'</div>'
    +(!item.archived&&canEditDiary()?btn(t('Записать приём'),'quickDose',id,'primary'):'')
    +(ownJournal()?'<div class="mm-actions">'+btn(t('Редактировать'),'medicineEdit',id)+btn(item.archived?t('Вернуть в список'):t('В архив'),'archiveAsk',id,'ghost sm')+'</div>':'')+'</div>');
}
const ownJournal=()=>!journal?.workspace;
const canEditDiary=()=>journal?.canEdit!==false;
const accessLabel=canEdit=>canEdit?t('Просмотр и редактирование записей'):t('Только просмотр');
const workspaceId=()=>new URLSearchParams(location.search).get('workspace')||'';
function workspaceUrl(id) {
  const url=new URL(location.href);
  if(id) url.searchParams.set('workspace',id);
  else url.searchParams.delete('workspace');
  url.hash='';
  return url.href;
}
const invitationToken=()=>location.hash.match(/^#invite=([a-f0-9]{64})$/)?.[1]||'';
function accountFields(includeName=true) {
  return (includeName?fLabel(t('Имя'),textField('name','','maxlength="60" autocomplete="name" required')):'')
    +fLabel(t('Логин'),textField('username','','minlength="3" maxlength="40" autocapitalize="none" spellcheck="false" autocomplete="username" required'));
}
function accountsPage() {
  const back=iconButton('back',t('В настройки'),'go','settings');
  if(!journal.accounts) {
    return pageHead(t('Аккаунты'),t('Отдельные дневники для каждого'),back)
      +('<section class="card mm-form"><p>'+t('Ваш дневник станет аккаунтом администратора. Для входа будет использоваться новый логин и ваш прежний пароль.')+'</p>')
      +btn(t('Включить аккаунты'),'enableAccountsForm','','primary')+'</section>';
  }
  const admin=journal.administration;
  if(!admin)return pageHead(t('Аккаунт'),journal.account.name,back);
  const shared=journal.walletAccounts;
  const status=shared?t('Пароль аккаунта используется в MyWorld Money и в дневнике давления.')
    :admin.open?t('Новые пользователи могут создать свой дневник.'):t('Регистрация закрыта. Существующие аккаунты по-прежнему доступны.');
  const users=admin.users.map(user=>{
    const description=user.username+(user.admin?(' '+t('· Администратор')):user.deleting?(' '+t('· Ожидает удаления')):'');
    const action=user.admin||(shared&&user.deleting)?'':shared?'resetPasswordForm':'manageAccount';
    return row('shield',user.admin?'brand':'violet',user.name,description,action,user.id);
  });
  return pageHead(t('Аккаунты'),shared?'MyWorld':t('Управление регистрацией'),back)
    +'<section class="card mm-form"><div class="mm-card-head"><h2>'+(shared?t('Аккаунты MyWorld'):t('Открытая регистрация'))+'</h2>'+tile('shield','violet')+'</div>'
    +'<p class="mm-hint">'+status+('</p><p>'+t('Зарегистрировано аккаунтов ·')+' ')+admin.count+'</p>'
    +(shared?'':btn(t('Изменить доступ'),'accountSettingsForm','','tinted'))+'</section>'
    +section(t('Пользователи'))+block(users);
}
function passwordFields(currentLabel=t('Текущий пароль')) {
  return fLabel(currentLabel,textField('current','','type="password" maxlength="72" autocomplete="current-password" required'))
    +fLabel(t('Новый пароль'),textField('password','','type="password" minlength="10" maxlength="72" autocomplete="new-password" required'))
    +fLabel(t('Повторите новый пароль'),textField('confirmation','','type="password" minlength="10" maxlength="72" autocomplete="new-password" required'));
}
function accountUser(id) {
  return journal.administration?.users?.find(user=>user.id===id&&!user.admin);
}
function enableAccountsForm() {
  form(t('Включить аккаунты'),'enableAccounts','',accountFields()+check('open',t('Открыть регистрацию новых пользователей'),true)
    +('<p class="mm-hint">'+t('У каждого пользователя будет свой дневник. Для доступа к вашему нужно отдельное приглашение.')+'</p>'),t('Включить'));
}
function sharingPage() {
  const back=iconButton('back',t('В настройки'),'go','settings');
  if(journal.walletAccounts&&!journal.accounts) return pageHead(t('Общий доступ'),t('Доступен с аккаунтом MyWorld'),back)
    +'<section class="card mm-form">'+btn(t('Войти с аккаунтом MyWorld'),'walletLoginForm','','primary')+'</section>';
  if(!journal.accounts) return pageHead(t('Общий доступ'),t('Сначала включите аккаунты'),back)
    +'<section class="card mm-form">'+btn(t('Открыть настройки аккаунтов'),'go','settings/accounts','primary')+'</section>';
  const outgoing=journal.shares||[], incoming=journal.shared||[];
  return pageHead(t('Общий доступ'),t('Приглашения и доступные дневники'),back)
    +(ownJournal()?section(t('Мой дневник'),btn(t('Пригласить'),'createShare','','tinted sm'))
      +(outgoing.length?block(outgoing.map(share=>row('link',share.canEdit?'violet':'sky',share.label,
        [share.member||t('Ожидает принятия'),accessLabel(share.canEdit)].join(' · '),'manageShare',share.id)))
        :empty(t('Вы пока никому не открывали доступ.'))):'')
    +section(t('Поделились со мной'))+(incoming.length?block(incoming.map(share=>row('heart','brand',share.name,
      share.label+' · '+accessLabel(share.canEdit),'openWorkspace',share.id))):empty(t('Общих дневников пока нет.')));
}
function showInvitation(token) {
  const url=new URL(workspaceUrl(''));
  url.hash='invite='+token;
  showDialog(t('Ссылка-приглашение'),('<div class="mm-form"><p class="mm-hint">'+t('Отправьте ссылку нужному человеку. После принятия она привязывается к его аккаунту.')+'</p>')
    +fLabel(t('Ссылка'),textField('invitation',url.href,'readonly id="pressure-invite-link"'))
    +btn(t('Копировать ссылку'),'copyInvitation','','primary')+'</div>');
}
async function copyInvitation() {
  const input=dialog.querySelector('#pressure-invite-link');
  if(!input)return;
  try {await navigator.clipboard.writeText(input.value);showToast(t('Ссылка скопирована'));}
  catch {input.focus();input.select();}
}
function reviewInvitation() {
  if(!invitationToken()||!journal?.signedIn||!journal.accounts)return;
  form(t('Принять приглашение?'),'joinShare','',textField('token',invitationToken(),'type="hidden"')
    +('<p class="mm-hint">'+t('Общий дневник появится в разделе «Общий доступ» вашего аккаунта.')+'</p>'),t('Принять'));
}

function settingsRows(query='') {
  const reminders=Object.values(journal.preferences.reminders).filter(rule=>rule.enabled);
  const term=query.trim().toLocaleLowerCase(locale);
  const groups=ownJournal()?[
    ...(term?[[t('Профиль'),profileActions()]]:[]),
    [t('Измерения'),[
      ['clock','gold',t('Напоминания о замерах'),
        reminders.length?(t('Утро и вечер ·')+' ')+reminders.map(rule=>rule.time).join(' · '):t('По времени и после приёма'),'reminderSettings','',t('будильник уведомления звук push повторный замер после таблетки')],
      ['chart','violet',t('Окно сравнения'),t('Интервал до и после приёма'),'compareSettings'],
      ['chart','brand',t('Настроить статистику'),t('Выбрать видимые графики и блоки'),'statsPreferences'],
      ['heart','brand',t('Как измерять дома'),t('Памятка по домашним измерениям'),'help'],
    ]],
    [t('Приложение'),[
      ['sun','gold',t('Внешний вид'),t('Название, тема и цвет акцента'),'appearance','',t('Размер текста')],
      ['globe','sky',t('Язык'),languageName(),'languageSettings'],
      ['download','brand',t('Установить приложение'),t('Добавить ярлык на главный экран'),'installApp'],
    ]],
    [t('Аккаунт и доступ'),[
      ...(journal.administration||(!journal.walletAccounts&&!journal.accounts)?[['shield','violet',t('Аккаунты'),journal.walletAccounts?t('Пользователи MyWorld и смена паролей'):t('Регистрация и управление аккаунтами'),'go','settings/accounts']]:[]),
      ...(journal.walletAccounts&&!journal.accounts?[['shield','violet',t('Аккаунт MyWorld'),t('Войти с логином от кошелька'),'walletLoginForm']]:[]),
      ...(legacyAccess&&journal.canLinkLegacy?[['link','teal',t('Привязать старый дневник'),t('Открывать прежние записи из аккаунта MyWorld'),'linkLegacyForm']]:[]),
      ['link','violet',t('Общий доступ'),t('Приглашения и общие дневники'),'go','settings/sharing'],
    ]],
    [t('Данные'),[
      ['download','teal',t('Экспорт и резервные копии'),t('CSV, копия JSON и восстановление'),'go','settings/data',t('бэкап')],
    ]],
  ]:[
    [t('Дневники'),[
      ['home','brand',t('Мой дневник'),t('Вернуться к своим записям'),'openWorkspace'],
      ['link','violet',t('Общие дневники'),t('Дневники, к которым есть доступ'),'go','settings/sharing'],
    ]],
    [t('Приложение'),[
      ['globe','sky',t('Язык'),languageName(),'languageSettings'],
    ]],
    [t('Доступ'),[
      ['shield','red',t('Отказаться от доступа'),t('Убрать этот дневник из списка общих'),'leaveAsk'],
    ]],
  ];
  const content=groups.map(([group,items])=>{
    const visible=items.filter(([, ,name,description, , ,keywords=''])=>
      [group,name,description,keywords].join(' ').toLocaleLowerCase(locale).includes(term));
    if(!visible.length)return '';
    return section(group)+block(visible.map(([glyph,color,name,description,action,id])=>row(glyph,color,name,description,action,id)));
  }).join('');
  return content||empty(t('По запросу ничего не найдено.'));
}
const profileName=()=>journal.account?.name||journal.profileName||'';
function profileCard() {
  const name=profileName();
  const initials=name.match(/(?:^|\s)\p{L}\p{M}*/gu)?.slice(0,2).map(letter=>letter.trim().toLocaleUpperCase(locale)).join('');
  const subtitle=journal.account?(t('Логин ·')+' ')+journal.account.username:t('Профиль');
  return `<button type="button" class="card mm-profile-card" data-act="go" data-id="settings/profile">
    <span class="mm-profile-avatar" aria-hidden="true">${initials?esc(initials):icon('family')}</span>
    <span class="mm-profile-copy"><strong>${esc(name||t('Профиль'))}</strong>${name||journal.account?`<span class="mm-meta">${esc(subtitle)}</span>`:''}</span>${icon('next','mm-chev')}</button>`;
}
function profileActions() {
  return [
    ['pencil','violet',t('Изменить имя'),profileName(),'profileNameForm'],
    ['shield','sky',t('Изменить пароль'),'','passwordForm'],
    ['shield','teal',t('Автовход'),journal.remembered?t('Включён на этом устройстве'):t('Выключен на этом устройстве'),'rememberForm','',t('запомнить вход пароль')],
    ['shield','red',t('Выйти'),'','logoutAsk'],
  ];
}
function profilePage() {
  return pageHead(t('Профиль'),journal.account?(t('Логин ·')+' ')+journal.account.username:'',iconButton('back',t('В настройки'),'go','settings'))
    +block(profileActions().map(([glyph,color,name,description,action])=>row(glyph,color,name,description,action)));
}
function settingsPage() {
  const search='<label class="mm-settings-search">'+icon('search')
    +('<input class="field" id="pressure-settings-search" type="search" aria-label="'+t('Поиск по настройкам')+'" placeholder="'+t('Поиск по настройкам')+'"></label>');
  return pageHead(t('Настройки'),ownJournal()?'':journal.ownerName,iconButton('back',t('На главную'),'go',''))
    +search+(ownJournal()?profileCard():'')+'<div id="pressure-settings-results">'+settingsRows()+'</div>'
    +(walletAvailable?walletLink('MyWorld Money'):'')
    +`<p class="mm-release">${t('Версия приложения')} · <a href="https://github.com/renat2985/pressure/releases/tag/<?= PRESSURE_RELEASE ?>" target="_blank" rel="noopener"><?= PRESSURE_RELEASE ?></a></p>`+sourceLink();
}
const reminderLabels={morning:t('Утренний замер'),evening:t('Вечерний замер')};
const reminderNotice=document.querySelector('#pressure-reminder');
const reminderKey='pressure-reminders:'+location.pathname;
let dismissedReminders={}, shownReminder='';
const soundKey='pressure-sound:'+location.pathname;
let soundEnabled=false, audio, lastSound='';
try {soundEnabled=localStorage.getItem(soundKey)==='1';} catch {}
function unlockSound() {
  const Audio=window.AudioContext||window.webkitAudioContext;
  if (!Audio) return Promise.resolve(false);
  audio??=new Audio();
  if (audio.state==='running') return Promise.resolve(true);
  return audio.resume().then(()=>audio.state==='running');
}
function playReminderSound() {
  if (!audio || audio.state!=='running') return false;
  const start=audio.currentTime;
  [660,880,660].forEach((frequency,index)=>{
    const tone=audio.createOscillator(), volume=audio.createGain(), at=start+index*.17;
    tone.frequency.value=frequency;
    volume.gain.setValueAtTime(.001,at);
    volume.gain.linearRampToValueAtTime(.12,at+.025);
    volume.gain.exponentialRampToValueAtTime(.001,at+.13);
    tone.connect(volume).connect(audio.destination);
    tone.start(at);tone.stop(at+.14);
  });
  return true;
}
async function toggleSound() {
  const next=!soundEnabled;
  if(next) {
    try {
      if(!await unlockSound()) throw Error();
    } catch {showToast(t('Браузер не разрешил воспроизвести звук.'));return;}
  }
  soundEnabled=next;
  try {localStorage.setItem(soundKey,next?'1':'0');} catch {}
  if(next)playReminderSound();
  updatePushPanel();
}
document.addEventListener('pointerdown',()=>{
  if(soundEnabled && journal?.signedIn) void unlockSound().catch(()=>{});
},{passive:true});

let pushRegistration, pushStatus, currentDevice='', pushWorking=false, pushError='';
const pushSupported=()=>window.isSecureContext && 'Notification' in window && 'PushManager' in window && 'serviceWorker' in navigator;
const pushZoneKey='pressure-push-zone:'+location.pathname;
async function deviceId(subscription) {
  const digest=await crypto.subtle.digest('SHA-256',new TextEncoder().encode(subscription.endpoint));
  return [...new Uint8Array(digest)].map(byte=>byte.toString(16).padStart(2,'0')).join('');
}
function updatePushPanel() {
  const panel=dialog.querySelector('#pressure-notifications');
  if(!panel)return;
  const enabled=pushStatus?.devices.includes(currentDevice);
  const apple=/iPhone|iPad|iPod/i.test(navigator.userAgent)||(navigator.platform==='MacIntel'&&navigator.maxTouchPoints>1);
  panel.innerHTML=('<h3>'+t('Уведомления на этом устройстве')+'</h3>')
    +(!pushSupported()?'<p class="mm-hint">'+(apple?t('На iPhone или iPad добавьте дневник на экран «Домой» и откройте его по ярлыку.'):t('Для push требуется HTTPS и браузер с поддержкой уведомлений.'))+'</p>'
      :!pushStatus?'<p class="mm-hint">'+(pushError?t('Подготовка push не удалась.'):t('Проверяем настройки…'))+'</p>'
      :!pushStatus.key?('<p class="mm-hint">'+t('Для отправки push на сервере нужны PHP cURL и OpenSSL.')+'</p>')
      :'<div class="mm-actions">'+btn(enabled?t('Отключить push'):t('Включить push'),'togglePush','','tinted sm',pushWorking||!pushRegistration)
        +(enabled?btn(t('Тест push'),'testPush','','ghost sm',pushWorking):'')+'</div>'
        +'<p class="mm-hint">'+(pushStatus.workerActive?t('Серверный планировщик работает.'):t('Для push при закрытом дневнике запускайте cron раз в минуту.'))+'</p>')
    +(pushError?'<p class="mm-danger" role="status">'+esc(pushError)+'</p>':'')
    +((journal.administration||(!journal.accounts&&!journal.walletAccounts))
      ?btn(t('Cron через HTTPS'),'cronSettings','','tinted sm'):'')
    +'<div class="mm-actions">'+btn(soundEnabled?t('Выключить звук в дневнике'):t('Включить звук в дневнике'),'toggleSound','','tinted sm')+'</div>'
    +('<p class="mm-hint">'+t('Звук в открытом дневнике можно включить здесь. Звук системных уведомлений задаётся в настройках устройства.')+'</p>');
}
function cronSettings() {
  showDialog(t('Cron через HTTPS'),'<div id="pressure-cron-panel" class="mm-form">'
    +'<p class="mm-hint">'+t('Новый ключ заменит предыдущий. Скопируйте команду сразу после создания.')+'</p>'
    +btn(t('Создать ключ и команду'),'createCronKey','','primary')
    +'<p class="mm-error" role="alert"></p></div>');
}
async function createCronKey(id,button) {
  const panel=button.closest('#pressure-cron-panel');
  if(!panel||button.disabled)return;
  button.disabled=true;
  try {
    const {key}=await call('change',{action:'cronKeyRotate'});
    if(!dialog.open||!panel.isConnected)return;
    const url=new URL(location.pathname,location.origin);
    url.searchParams.set('cron','reminders');
    const command="/usr/bin/wget -q -O /dev/null --tries=1 --timeout=45 --max-redirect=0 --post-data=run=1"
      +" --header='X-Pressure-Cron-Key: "+key+"' '"+url.href+"'";
    panel.innerHTML=fLabel(t('Команда для планировщика'),
      '<textarea class="field" rows="5" id="pressure-cron-command" readonly spellcheck="false">'+esc(command)+'</textarea>')
      +'<p class="mm-hint">'+t('Вставьте команду в планировщик и выберите запуск каждую минуту.')+'</p>'
      +btn(t('Копировать команду'),'copyCronCommand','','primary');
    panel.querySelector('[data-act="copyCronCommand"]').focus({preventScroll:true});
  } catch (issue) {
    panel.querySelector('.mm-error').textContent=issue.message;
  } finally {
    button.disabled=false;
  }
}
async function copyCronCommand() {
  const input=dialog.querySelector('#pressure-cron-command');
  if(!input)return;
  try {await navigator.clipboard.writeText(input.value);showToast(t('Команда скопирована'));}
  catch {input.focus();input.select();}
}
async function syncPushTimezone(subscription) {
  let previous;
  try {previous=localStorage.getItem(pushZoneKey);} catch {}
  const zone=browserTimezone();
  if(previous===zone)return;
  const status=await call('push');
  if(!status.devices.includes(await deviceId(subscription)))return;
  await call('change',{action:'pushSubscribe',endpoint:subscription.endpoint,timezone:zone});
  try {localStorage.setItem(pushZoneKey,zone);} catch {}
}
function registerPressureWorker() {
  return navigator.serviceWorker.register(location.pathname+'?worker=1&lang='+language,{scope:location.pathname});
}
async function refreshPressureWorkerLanguage() {
  if(!('serviceWorker' in navigator))return;
  try {
    const registration=await navigator.serviceWorker.getRegistration(location.pathname);
    if(!registration||new URL(registration.scope).pathname!==location.pathname)return;
    const worker=registration.installing||registration.waiting||registration.active;
    if(worker&&new URL(worker.scriptURL).searchParams.get('lang')!==language)await registerPressureWorker();
  } catch {}
}
async function preparePush() {
  if(!pushSupported()) {updatePushPanel();return;}
  try {
    pushStatus=await call('push');
    if(!pushStatus.key) {updatePushPanel();return;}
    await registerPressureWorker();
    pushRegistration=await navigator.serviceWorker.ready;
    const subscription=await pushRegistration.pushManager.getSubscription();
    currentDevice=subscription?await deviceId(subscription):'';
    if(subscription&&pushStatus.devices.includes(currentDevice))await syncPushTimezone(subscription);
    pushError='';
  } catch (issue) {pushError=issue.message;}
  updatePushPanel();
}
async function restorePushTimezone() {
  if(!ownJournal() || !pushSupported() || Notification.permission!=='granted')return;
  try {
    const registration=await navigator.serviceWorker.getRegistration(location.pathname);
    if(!registration || new URL(registration.scope).pathname!==location.pathname)return;
    const subscription=await registration.pushManager.getSubscription();
    if(!subscription || !journal?.signedIn)return;
    await syncPushTimezone(subscription);
  } catch {}
}
async function togglePush() {
  if(!pushRegistration||!pushStatus?.key||pushWorking)return;
  pushWorking=true;pushError='';
  try {
    if(pushStatus.devices.includes(currentDevice)) {
      await call('change',{action:'pushUnsubscribe',device:currentDevice});
      pushStatus.devices=pushStatus.devices.filter(id=>id!==currentDevice);
      const subscription=await pushRegistration.pushManager.getSubscription();
      if(subscription) await subscription.unsubscribe();
      currentDevice='';
      try {localStorage.removeItem(pushZoneKey);} catch {}
    } else {
      if(await Notification.requestPermission()!=='granted') throw Error(t('Разрешите уведомления в настройках браузера или телефона.'));
      const packed=pushStatus.key.replace(/-/g,'+').replace(/_/g,'/');
      const key=Uint8Array.from(atob(packed),character=>character.charCodeAt(0));
      let subscription=await pushRegistration.pushManager.getSubscription();
      const oldKey=subscription?.options.applicationServerKey;
      if(oldKey && (oldKey.byteLength!==key.length||new Uint8Array(oldKey).some((byte,i)=>byte!==key[i]))) {
        await subscription.unsubscribe();
        subscription=null;
      }
      subscription??=await pushRegistration.pushManager.subscribe({userVisibleOnly:true,applicationServerKey:key});
      const zone=browserTimezone();
      const result=await call('change',{action:'pushSubscribe',endpoint:subscription.endpoint,timezone:zone});
      currentDevice=result.device;
      pushStatus.devices.push(currentDevice);
      try {localStorage.setItem(pushZoneKey,zone);} catch {}
    }
  } catch (issue) {pushError=issue.message;}
  finally {pushWorking=false;updatePushPanel();}
}
async function testPush() {
  if(!currentDevice||pushWorking)return;
  pushWorking=true;pushError='';updatePushPanel();
  try {await call('change',{action:'pushTest',device:currentDevice});showToast(t('Тест отправлен в службу уведомлений.'));}
  catch (issue) {
    pushError=issue.message;
    try {pushStatus=await call('push');} catch {}
  }
  finally {pushWorking=false;updatePushPanel();}
}
function reminderSettings() {
  const schedule=journal.preferences.reminders;
  const postDose=journal.preferences.postDoseReminder||{};
  const dailyRows=Object.entries(reminderLabels).map(([slot,label])=>{
    const timeLabel=slot==='morning'?t('Время утреннего замера'):t('Время вечернего замера');
    return `<div class="pressure-reminder-row">${check(slot+'Enabled',label,schedule[slot].enabled)}
      <label class="pressure-reminder-control">${textField(slot+'Time',schedule[slot].time,`type="time" aria-label="${timeLabel}" required`)}</label></div>`;
  }).join('');
  const interval=textField('postDoseMinutes',postDose.minutes??'',
    ('type="number" min="1" max="480" step="1" inputmode="numeric" placeholder="—" aria-label="'+t('Напомнить через, в минутах')+'"')+(postDose.enabled?' required':''));
  form(t('Напоминания о замерах'),'reminders','',
    `${'<section class="card pressure-reminder-card" aria-labelledby="pressure-daily-title">\n      <h4 class="mm-card-title" id="pressure-daily-title">'+t('Ежедневные замеры')+'</h4>\n      '}${dailyRows}${'<p class="mm-hint">'+t('По местному времени устройства.')+'</p>\n    </section>\n    <section class="card pressure-reminder-card">\n      '}${check('postDoseEnabled',t('Повторный замер после приёма'),postDose.enabled)}${'\n      <label class="pressure-reminder-row"><span>'+t('Напомнить через')+'</span>\n        <span class="pressure-reminder-control">'}${interval}${'<span aria-hidden="true">'+t('мин')+'</span></span>\n      </label>\n      <p class="mm-hint">'+t('Укажите интервал, согласованный с врачом. Настройка применяется к новым записям о приёмах.')+'</p>\n    </section>'}`, t('Сохранить'),
    '<section id="pressure-notifications" class="card mm-form pressure-space"></section>');
  updatePushPanel();
  void preparePush();
}
function dueReminder(schedule, at, moment, lastReading, dismissed, zone) {
  const day=at.slice(0,10), clock=time(at);
  const pending=Object.entries(schedule).filter(([,rule])=>rule.enabled&&rule.time<=clock)
    .sort((a,b)=>b[1].time.localeCompare(a[1].time));
  if (!pending.length) return null;
  const [slot,rule]=pending[0];
  const scheduled=new Date(day+'T'+rule.time);
  const elapsed=moment.getTime()-scheduled.getTime();
  const key=day+'|'+slot+'|'+rule.time+'|'+zone;
  if (elapsed<0||elapsed>2*3600000||dismissed[slot]===key||lastReading>=scheduled.getTime()) return null;
  return {slot,key,time:rule.time};
}
function duePostDoseReminder(entries, now, lastReading) {
  let pending=null;
  for (const [id,entry] of Object.entries(entries)) {
    const appointment=entry.followUpAt*1000;
    if (entry.type!=='dose'||!appointment||appointment>now||now-appointment>=2*3600000||lastReading>=appointment) continue;
    if (!pending||appointment>pending.appointment) {
      pending={id,entry,appointment,key:id+'|'+appointment};
    }
  }
  return pending;
}
function updateReminder() {
  if (!journal?.signedIn || !ownJournal() || document.hidden) {reminderNotice.hidden=true;return;}
  try {dismissedReminders={...dismissedReminders,...JSON.parse(localStorage.getItem(reminderKey)||'{}')};} catch {}
  const moment=new Date(), zone=browserTimezone();
  const lastReading=Object.values(journal.entries).reduce((latest,entry)=>
    entry.type==='reading'&&entry.timestamp*1000<=moment.getTime()?Math.max(latest,entry.timestamp*1000):latest,-Infinity);
  const postDose=journal.preferences.postDoseReminder?.enabled?duePostDoseReminder(journal.entries,moment.getTime(),lastReading):null;
  const due=postDose||dueReminder(journal.preferences.reminders,localDateTime(moment,zone),moment,lastReading,dismissedReminders,zone);
  reminderNotice.hidden=!due;
  if (due && soundEnabled && lastSound!==due.key) {
    let played=false;
    try {played=localStorage.getItem(soundKey+':last')===due.key;} catch {}
    if (played || playReminderSound()) {
      lastSound=due.key;
      try {localStorage.setItem(soundKey+':last',due.key);} catch {}
    }
  }
  if (!due) {shownReminder='';return;}
  if (shownReminder===due.key) return;
  shownReminder=due.key;
  const heading=postDose?t('Повторный замер после приёма'):reminderLabels[due.slot];
  const detail=postDose?postDose.entry.name+(' '+t('· приём в')+' ')+time(localEntry(postDose.entry,zone))
    +(' '+t('· замер через')+' ')+Math.round((postDose.appointment-postDose.entry.timestamp*1000)/60000)+(' '+t('мин'))
    :(t('Запланировано на')+' ')+due.time;
  const dismiss=postDose?btn(t('Закрыть'),'dismissPostDose',postDose.id,'ghost sm'):btn(t('Закрыть'),'dismissReminder',due.slot,'ghost sm');
  reminderNotice.innerHTML='<div role="status"><h2 class="mm-card-title">'+heading+'</h2>'
    +'<p class="mm-hint">'+esc(detail)+'</p></div><div class="mm-actions">'
    +btn(t('Записать замер'),'newReading','','primary sm')+dismiss+'</div>';
}
function dismissReminder(slot) {
  dismissedReminders[slot]=shownReminder;
  try {localStorage.setItem(reminderKey,JSON.stringify(dismissedReminders));} catch {}
  updateReminder();
}
async function dismissPostDose(id) {
  requestBusy=true;
  try {accept(await call('change',{action:'dismissPostDose',id,version:journal.version}));render();}
  catch (issue) {showToast(issue.message);}
  finally {requestBusy=false;}
}
function dataPage() {
  return pageHead(t('Данные'),t('Экспорт и резервное копирование'),iconButton('back',t('В настройки'),'go','settings'))
    +block([row('download','brand',t('Экспорт PDF'),t('Отчёт за выбранный период для печати'),'printReport'),
      row('download','sky',t('Экспорт CSV'),t('Все записи для просмотра и передачи врачу'),'download','csv'),
      row('download','teal',t('Скачать резервную копию'),t('JSON с записями, справочником и настройками'),'download','backup'),
      row('download','orange',t('Восстановить из JSON'),t('Заменить текущий журнал резервной копией'),'restoreAsk')]);
}
function printReport() {
  const action=esc(location.pathname);
  const end=today();
  showDialog(t('Экспорт PDF'),'<form class="mm-form" action="'+action+'" method="get" target="_blank" rel="noopener">'
    +'<input type="hidden" name="api" value="print"><input type="hidden" name="lang" value="'+esc(language)+'">'
    +'<div class="mm-grid2 mm-entry-pair">'+fLabel(t('Начало периода'),dateControl('from',dayShift(end,-29)))
    +fLabel(t('Конец периода'),dateControl('to',end))+'</div>'
    +'<p class="mm-error" role="alert"></p>'
    +'<p class="mm-hint">'+t('Оставьте даты пустыми, чтобы включить все записи.')+'</p>'
    +'<button type="submit" class="btn primary">'+t('Открыть отчёт')+'</button></form>');
  const report=dialog.querySelector('form');
  report.addEventListener('submit', event=>{
    const {from,to}=report.elements;
    const invalid=from.value && to.value && from.value>to.value;
    report.querySelector('.mm-error').textContent=invalid?t('Проверьте даты отчёта.'):'';
    if(invalid) event.preventDefault();
  });
}
function appearance(compareOnly=false) {
  const settings=journal.preferences;
  const fields=(compareOnly?textField('name',settings.name,'type="hidden"')+textField('theme',settings.theme,'type="hidden"')+textField('accent',settings.accent,'type="hidden"')
    :fLabel(t('Название'),textField('name',settings.name,'maxlength="60" required'))
      +fLabel(t('Тема'),choose('theme',themeOptions,settings.theme))+fLabel(t('Цвет акцента'),choose('accent',accentOptions,settings.accent))
      +fLabel(t('Размер текста'),choose('textSize',textSizes,textSize)))
    +(compareOnly?fLabel(t('Окно сравнения'),choose('hours',windowOptions,String(settings.hours)))
      +('<p class="mm-hint">'+t('Этот интервал определяет, какие уже записанные измерения попадут в сравнение.')+'</p>')
      :textField('hours',String(settings.hours),'type="hidden"'));
  form(compareOnly?t('Окно сравнения'):t('Внешний вид'),'preferences','',fields);
}
function statsPreferences() {
  const enabled=new Set(journal.preferences.statsCards ?? Object.keys(statsCards));
  form(t('Настроить статистику'),'statsPreferences','',
    '<div class="mm-panel-options">'+Object.entries(statsCards).map(([id,[label,glyph,color]])=>
      '<label class="mm-panel-option">'+tile(glyph,color)+'<span class="mm-grow">'+esc(label)+'</span>'
      +'<input type="checkbox" name="statsCards" value="'+esc(id)+'"'+(enabled.has(id)?' checked':'')+'>'
      +'<span class="mm-panel-switch" aria-hidden="true"></span></label>').join('')+'</div>');
}
function help() {
  showDialog(t('Как измерять дома'),('<div class="mm-form"><p>'+t('Перед замером спокойно посидите 5 минут. Если врач не дал другую схему, запишите два показания с интервалом примерно в минуту.')+'</p>')
    +('<a class="btn tinted" href="https://www.heart.org/en/health-topics/high-blood-pressure/understanding-blood-pressure-readings/monitoring-your-blood-pressure-at-home" target="_blank" rel="noopener noreferrer">'+t('Памятка по домашнему измерению')+'</a></div>'));
}
function record(id) {
  const e=journal.entries[id];
  if (!e) return;
  const dose=e.type==='dose';
  const pairs=dose?aroundDose(ordered(),[id,e]):null;
  showDialog(dose?e.name:t('Измерение давления'),'<section class="card"><div class="mm-balance-head"><div class="mm-grow"><div class="mm-value">'
    +esc(dose?e.dose:bp(e))+'</div><p class="mm-hint">'+(dose?(t('Фактический приём ·')+' '):(t('мм рт. ст. ·')+' '))+stamp(localEntry(e))+'</p>'
    +(!dose&&e.pulse!==null?('<p class="mm-hint">'+t('Пульс ·')+' ')+e.pulse+(' '+t('уд/мин')+'</p>'):'')+'</div>'+tile(dose?'pill':'heart',dose?'violet':'brand')+'</div>'
    +(e.note?'<p class="mm-read-note pressure-space">'+esc(e.note)+'</p>':'')+tagChips(e)
    +(pairs?'<div class="mm-grid2 pressure-space pressure-pair-values">'+pairCell(t('До приёма'),pairs.before,e)+pairCell(t('После приёма'),pairs.after,e)+'</div>'
      +pairNotes(e,pairs):'')+'</section>'
    +(canEditDiary()?'<div class="mm-actions pressure-space">'+btn(t('Редактировать'),'edit',id,'tinted')+btn(t('Удалить'),'deleteAsk',id,'danger')+'</div>':''));
}
function medicineComment(item) {
  return item.comment?('<div class="pressure-space"><span class="mm-hint">'+t('Комментарий к препарату')+'</span><p class="mm-read-note">')+esc(item.comment)+'</p></div>':'';
}
function frequentTags() {
  const usage=new Map();
  for (const entry of Object.values(journal.entries)) {
    for (const tag of tagsOf(entry)) {
      const current=usage.get(tag)||{count:0,lastUse:-Infinity};
      current.count++;
      current.lastUse=Math.max(current.lastUse,entry.timestamp);
      usage.set(tag,current);
    }
  }
  return [...usage].sort(([a,x],[b,y])=>y.count-x.count||y.lastUse-x.lastUse||a.localeCompare(b,locale)).map(([tag])=>tag);
}
const splitEntryTags=value=>value.split(',').map(tag=>tag.trim());
const tagSearchText=tag=>tag.replace(/^#/,'').toLocaleLowerCase(locale);
function selectedEntryTags(known,value,search=false) {
  const parts=splitEntryTags(value);
  if (search&&!known.includes(parts.at(-1))) parts.pop();
  return [...new Set(parts.filter(Boolean))].map(tag=>
    '<button type="button" class="mm-label-chip" data-selected-tag="'+esc(tag)+'" aria-label="'+esc((t('Убрать метку')+' ')+tagLabel(tag))
    +'"><span>'+esc(tagLabel(tag))+'</span><span aria-hidden="true">×</span></button>').join('');
}
function entryTagSuggestions(known,value,search=false) {
  const parts=splitEntryTags(value), last=parts.at(-1);
  const query=search&&!known.includes(last)?tagSearchText(last):'';
  const matches=query?known.filter(tag=>tagSearchText(tag).includes(query)):[];
  return (matches.length?matches:known).slice(0,8).map(tag=>
    '<button type="button" class="mm-label-chip" data-suggested-tag="'+esc(tag)+'" aria-pressed="'+parts.includes(tag)+'"'
    +(matches.length?' data-complete-tag':'')+'>'+esc(tagLabel(tag))+'</button>').join('');
}
function bindEntryTagSuggestions(known) {
  const group=dialog.querySelector('[data-entry-tags]');
  const field=group.querySelector('input[name=tags]');
  const choices=group.querySelector('[data-entry-tag-suggestions]');
  const selected=group.querySelector('[data-entry-selected-tags]');
  const status=group.querySelector('[data-entry-tag-status]');
  let searching=false;
  function refreshTags() {
    selected.innerHTML=selectedEntryTags(known,field.value,searching);
    selected.hidden=!selected.firstElementChild;
    choices.innerHTML=entryTagSuggestions(known,field.value,searching);
  }
  field.addEventListener('input',()=>{
    searching=true;
    status.textContent='';
    refreshTags();
  });
  group.addEventListener('focusout',event=>{
    if (!searching||!event.relatedTarget||group.contains(event.relatedTarget)) return;
    searching=false;
    refreshTags();
  });
  group.addEventListener('click',event=>{
    const button=event.target.closest('button[data-suggested-tag],button[data-selected-tag]');
    if (!button||requestBusy) return;
    if (button.hasAttribute('data-selected-tag')) {
      const position=[...selected.children].indexOf(button);
      field.value=splitEntryTags(field.value).filter(tag=>tag!==button.dataset.selectedTag).join(', ');
      status.textContent='';
      refreshTags();
      (selected.children[position]||selected.lastElementChild||group.querySelector('details:not([open]) > summary')||field)
        .focus({preventScroll:true});
      return;
    }
    const tag=button.dataset.suggestedTag, parts=splitEntryTags(field.value);
    const completing=button.hasAttribute('data-complete-tag');
    if (!completing&&parts.includes(tag)) {
      field.value=parts.filter(value=>value&&value!==tag).join(', ');
    } else {
      if (completing) parts.pop();
      const tags=[...new Set([...parts.filter(Boolean),tag])], next=tags.join(', ');
      if (tags.length>10||next.length>field.maxLength||new TextEncoder().encode(next).length>480) {
        status.textContent=tags.length>10?t('Можно добавить до десяти меток.'):t('Метки получились слишком длинными.');
        return;
      }
      field.value=next;
    }
    searching=false;
    status.textContent='';
    refreshTags();
    ([...choices.children].find(item=>item.dataset.suggestedTag===tag)
      ||[...selected.children].find(item=>item.dataset.selectedTag===tag)||field).focus({preventScroll:true});
  });
}
function entryForm(type,id='',prefill='') {
  const e=journal.entries[id]||{};
  const dose=type==='dose', selected=!id&&dose?catalog()[prefill]:null;
  const medicineId=selected?prefill:(e.medicineId||'');
  const number='inputmode="numeric" pattern="[0-9]{1,3}" maxlength="3"';
  const zone=browserTimezone(), at=id?localEntry(e,zone):localNow();
  const known=frequentTags(), tagValue=tagsOf(e).join(', ');
  const tagInput=fLabel(t('Метки'),textField('tags',tagValue,('maxlength="160" placeholder="'+t('Например, утро, после прогулки')+'"')));
  const tagOptions=tagInput+('<div class="mm-label-chips pressure-tag-suggestions" role="group" aria-label="'+t('Ранее использованные метки')+'" data-entry-tag-suggestions')
    +(known.length?'':' hidden')+'>'+entryTagSuggestions(known,tagValue)+'</div>';
  const tags='<div class="mm-field-group" data-entry-tags>'
    +('<div class="mm-label-chips pressure-selected-tags" role="group" aria-label="'+t('Выбранные метки')+'" data-entry-selected-tags')
    +(tagValue?'':' hidden')+'>'+selectedEntryTags(known,tagValue)+'</div>'
    +(selected?('<details><summary>'+t('Метки')+'</summary><div class="mm-form pressure-space">')+tagOptions+'</div></details>':tagOptions)
    +'<p class="mm-hint pressure-tag-limit" role="status" data-entry-tag-status></p></div>';
  const note=fLabel(dose?t('Заметка к этому приёму'):t('Заметка'),
    '<textarea class="field" name="note" rows="2" maxlength="500" '+(dose?('placeholder="'+t('Например, после пробуждения')+'"'):'')+'>'+esc(e.note)+'</textarea>');
  const fields=dose?textField('medicineId',medicineId,'type="hidden"')
      +(selected?'<div class="card"><div class="mm-actions">'+tile('pill','violet')+'<strong>'+esc(selected.name)+'</strong></div>'+medicineComment(selected)+'</div>'
        :fLabel(t('Препарат'),textField('name',e.name,'required maxlength="100"')))
      +fLabel(t('Фактически принятая доза'),textField('dose',e.dose??selected?.usualDose,('required maxlength="60" placeholder="'+t('Например, 5 мг')+'"')))
    :'<div class="mm-grid2">'+fLabel(t('Верхнее · мм рт. ст.'),textField('systolic',e.systolic,number+' required'))
      +fLabel(t('Нижнее · мм рт. ст.'),textField('diastolic',e.diastolic,number+' required'))+'</div>'
      +fLabel(t('Пульс · уд/мин (по желанию)'),textField('pulse',e.pulse,number));
  form(id?(dose?t('Изменить приём'):t('Изменить измерение')):(dose?t('Приём лекарства'):t('Новое измерение')),'save',id,
    textField('type',type,'type="hidden"')+textField('timezone',zone,'type="hidden"')+fields
    +'<div class="mm-grid2 mm-entry-pair">'+fLabel(t('Дата'),dateControl('date',at.slice(0,10),'required'))+fLabel(t('Время'),textField('time',time(at),'type="time" required'))+'</div>'
    +('<p class="mm-hint">'+t('Часовой пояс устройства ·')+' ')+esc(zone)+'</p>'
    +note+tags,
    selected?t('Подтвердить приём'):t('Сохранить'));
  bindEntryTagSuggestions(known);
}
function render(navigation='PUSH') {
  if (!journal?.signedIn) {loginPage();updateReminder();return;}
  const wanted=route();
  const pages={'':home,history:historyPage,stats:statsPage,medicines:medicinesPage,settings:settingsPage,'settings/data':ownJournal()?dataPage:settingsPage,
    'settings/profile':ownJournal()?profilePage:settingsPage,'settings/accounts':ownJournal()?accountsPage:settingsPage,'settings/sharing':sharingPage};
  const page=Object.hasOwn(pages,wanted)?pages[wanted]:home;
  const motion=currentRoute===wanted?'':pageMotion('/'+(currentRoute||''),'/'+wanted,navigation);
  if (currentRoute!==wanted) window.scrollTo(0,0);
  currentRoute=wanted;
  const shared=ownJournal()?'':('<div class="mm-between mm-shared-context"><p class="mm-hint">'+t('Дневник ·')+' ')+esc(journal.ownerName)+' · '+accessLabel(journal.canEdit)
    +'</p>'+btn(t('Мой дневник'),'openWorkspace','','ghost sm')+'</div>';
  app.innerHTML='<article class="page mm-page '+(motion?'v'+motion:'')+'">'+shared+page()+'</article>';
  labelPickers(app);
  syncInstallButtons();
  nav.hidden=false; document.body.classList.remove('no-tabbar');
  const navItem=(id,glyph,label)=>'<button type="button" class="'+(id===wanted?'on':'')+'" '+(id===wanted?'aria-current="page"':'')+' data-act="go" data-id="'+id+'"><span class="tab-ic">'+icon(glyph)+'</span><span>'+label+'</span></button>';
  nav.innerHTML=navItem('','home',t('Главная'))+navItem('history','list',t('История'))+(canEditDiary()?'<button type="button" class="start" data-act="add"><span class="cir">'+icon('plus')+('</span><span>'+t('Добавить')+'</span></button>'):'')
    +navItem('stats','chart',t('Статистика'))+navItem('medicines','pill',t('Лекарства'));
  updateReminder();
}
function resetHistory() {query=filteredDay=filterType=filterTag='';}
const actions={
  languageSettings, changeLanguage,
  toggleRegistration:()=>{registering=!registering;loginPage();},
  walletLoginForm:()=>form(t('Войти с аккаунтом MyWorld'),'login','',accountFields(false)
    +fLabel(t('Пароль'),textField('password','','type="password" maxlength="72" autocomplete="current-password" required'))
    +check('remember',t('Оставаться в системе на этом устройстве 30 дней'),journal?.rememberDefault!==false),t('Войти')),
  linkLegacyForm:()=>form(t('Привязать старый дневник'),'linkLegacy','',
    ('<p class="mm-hint">'+t('После привязки старые записи откроются в этом аккаунте MyWorld. Укажите пароль прежнего дневника.')+'</p>')
    +fLabel(t('Пароль старого дневника'),textField('current','','type="password" maxlength="72" autocomplete="current-password" required')),t('Привязать')),
  openWorkspace:id=>{location.assign(workspaceUrl(id));},
  enableAccountsForm,
  accountSettingsForm:()=>form(t('Регистрация'),'accountSettings','',check('open',t('Разрешить создавать аккаунты'),journal.administration?.open)),
  profileNameForm:()=>form(t('Изменить имя'),'profileName','',
    fLabel(t('Ваше имя'),textField('displayName',profileName(),'autocomplete="name" maxlength="64" required'))),
  passwordForm:()=>form(t('Изменить пароль'),'changePassword','',
    (journal.walletAccounts&&journal.accounts?('<p class="mm-hint">'+t('Новый пароль действует в обоих приложениях MyWorld.')+'</p>'):'')+passwordFields()),
  rememberForm:()=>form(t('Автовход'),'rememberDevice','',
    check('enabled',t('Оставаться в системе на этом устройстве 30 дней'),journal.remembered)
    +('<p class="mm-hint">'+t('Выход из дневника удаляет сохранённый вход на этом устройстве.')+'</p>')),
  manageAccount:id=>{
    const user=accountUser(id);
    if(user)showDialog(user.name,block([
      ...(user.deleting?[]:[row('shield','sky',t('Задать новый пароль'),'','resetPasswordForm',id)]),
      row('shield','red',t('Удалить аккаунт'),'','deleteAccountForm',id),
    ]));
  },
  resetPasswordForm:id=>{
    const user=accountUser(id);
    if(!user||user.deleting)return;
    const note=journal.walletAccounts?('<p class="mm-hint">'+t('Новый пароль будет действовать в обоих приложениях. Пользователю потребуется войти заново.')+'</p>'):'';
    form((t('Новый пароль ·')+' ')+user.name,'accountReset',id,note+passwordFields(t('Пароль администратора')),t('Сменить пароль'));
  },
  deleteAccountForm:id=>{
    const user=accountUser(id);
    if(user)form((t('Удалить аккаунт ·')+' ')+user.name+'?','accountDelete',id,
      fLabel(t('Пароль администратора'),textField('current','','type="password" maxlength="72" autocomplete="current-password" required'))
      +check('confirmed',t('Удалить аккаунт и его дневник навсегда'),false),t('Удалить'));
  },
  createShare:()=>form(t('Поделиться дневником'),'shareCreate','',fLabel(t('Для кого'),textField('label','',('required maxlength="60" placeholder="'+t('Например, для семьи')+'"')))
    +check('canEdit',t('Разрешить редактировать записи'),false)+('<p class="mm-hint">'+t('По умолчанию доступ только для просмотра.')+'</p>'),t('Создать ссылку')),
  manageShare:id=>{
    const share=journal.shares?.find(item=>item.id===id);
    if(!share)return;
    form((t('Доступ ·')+' ')+share.label,'shareUpdate',id,check('canEdit',t('Разрешить редактировать записи'),share.canEdit),
      t('Сохранить'),btn(t('Отозвать доступ'),'revokeAsk',id,'danger'));
  },
  revokeAsk:id=>form(t('Отозвать доступ?'),'shareRevoke',id,('<p class="mm-hint">'+t('Приглашение и доступ к дневнику будут отозваны.')+'</p>'),t('Отозвать')),
  leaveAsk:()=>form(t('Отказаться от доступа?'),'leaveShare','',('<p class="mm-hint">'+t('Дневник исчезнет из списка общих.')+'</p>'),t('Отказаться')),
  copyInvitation,
  go:(id,button)=>{if(nav.contains(button)&&id==='history')resetHistory();go(id,{tab:nav.contains(button)});},
  openHistory:()=>{resetHistory();go('history');},
  dayLog:()=>{resetHistory();filteredDay=focusDay||today();go('history');},
  day:id=>{focusDay=id;render();},
  week:id=>{weekOffset+=Number(id);const now=today();focusDay=weekOffset?dayShift(now,-((dateObject(now).getUTCDay()+6)%7)+7*weekOffset):now;render();},
  clearDay:()=>{filteredDay='';render();},
  tagHistory:id=>{if(dialog.open)dialog.close();resetHistory();filterTag=id;go('history');},
  period:id=>{period=Number(id);render();app.querySelector('.pressure-periods [aria-pressed=true]')?.focus();},
  routineMetric:id=>{
    if (!['systolic','diastolic'].includes(id)) return;
    routineMetric=id;
    render();
    app.querySelector('[data-act="routineMetric"][aria-pressed=true]')?.focus();
  },
  selectRoutineDay:(id,button)=>{
    if(!/^\d{4}-\d{2}-\d{2}$/.test(id)) return;
    const step=button.dataset.step;
    routineDay=id;
    render();
    const control=step?app.querySelector('.pressure-routine-day [data-step="'+step+'"]:not(:disabled)'):null;
    (control||app.querySelector('#pressure-routine-date'))?.focus({preventScroll:true});
  },
  doseChartView:id=>{
    if (!['levels','delta'].includes(id)) return;
    doseChartView=id;
    render();
    app.querySelector('[data-act="doseChartView"][aria-pressed=true]')?.focus();
  },
  usageMetric:id=>{
    if(!['count','amount'].includes(id))return;
    usageMetric=id;
    render();
    app.querySelector('[data-act="usageMetric"][aria-pressed=true]')?.focus();
  },
  doseUsageRange:id=>{
    const [first,last]=id.split('|');
    const items=ordered().filter(([,entry])=>{
      if(entry.type!=='dose'||(usageMedicine&&medicineKey(entry)!==usageMedicine))return false;
      const day=entryDay(entry);
      return day>=first&&day<=last;
    });
    if(items.length)showDialog(doseUsageRange(first,last),journalBlock(items,true));
  },
  openStatDay:id=>{resetHistory();filteredDay=id;go('history');},
  timelineDose:id=>{
    const simultaneous=ordered().filter(([,entry])=>entry.type==='dose'&&String(entry.timestamp)===id);
    if (simultaneous.length===1) record(simultaneous[0][0]);
    else if (simultaneous.length) showDialog(t('Приёмы в одно время'),journalBlock(simultaneous,true));
  },
  add:()=>showDialog(t('Добавить запись'),block([row('heart','brand',t('Измерение'),t('Давление и пульс'),'newReading'),row('pill','violet',t('Приём лекарства'),t('Препарат и доза'),'newDose')])),
  newReading:()=>{document.querySelector('#mm-toast').hidden=true;entryForm('reading');},
  newDose:pickDose,
  quickDose:id=>{if(catalog()[id]&&!catalog()[id].archived)entryForm('dose','',id);},
  newMedicineForDose:()=>medicineForm('',true),
  medicineEdit:id=>medicineForm(id),
  medicineDetails,
  dosePlanSettings,dosePlanForm,
  toggleDosePlan:()=>mutateDosePlan('planToggle','',{enabled:!journal.dosePlan.enabled}),
  askRemovePlanDose:id=>form(t('Удалить приём из плана?'),'planRemove',id,'',t('Удалить из плана')),
  markPlanDose:id=>mutateDosePlan('planMark',id),
  undoPlanDose:id=>mutateDosePlan('planUndo',id,{entryId:journal.dosePlan.today[id]}),
  archiveAsk:id=>{
    const item=catalog()[id];
    if(!item)return;
    const label=item.archived?t('Вернуть препарат'):t('Убрать в архив');
    form(label+'?','archiveMedicine',id,('<p class="mm-hint">'+t('История приёмов сохранится.')+'</p>'),label);
  },
  record,
  edit:id=>{if(journal.entries[id])entryForm(journal.entries[id].type,id);},
  deleteAsk:id=>form(t('Удалить запись?'),'delete',id,('<p class="mm-hint">'+t('Запись будет удалена из журнала и статистики.')+'</p>'),t('Удалить')),
  appearance:()=>appearance(),
  compareSettings:()=>appearance(true),
  statsPreferences,
  reminderSettings,dismissReminder,dismissPostDose,toggleSound,togglePush,testPush,cronSettings,createCronKey,copyCronCommand,
  help,installApp,
  printReport,
  download:id=>{location.href='?api='+id;},
  restoreAsk:()=>form(t('Восстановить журнал'),'restore','',
    fLabel(t('Резервная копия'),fileField('backup','.json,application/json','required'))
      +check('confirmed',t('Заменить текущие записи данными из этой копии'),false),t('Восстановить')),
  logoutAsk:()=>form(t('Выйти из журнала?'),'logout','',('<p class="mm-hint">'+t('При следующем входе понадобится пароль.')+'</p>'),t('Выйти')),
  close:()=>dialog.close(),
};
function showToast(message,repeat=false) {
  const toast=document.querySelector('#mm-toast');
  toast.textContent=message;
  if (repeat) toast.insertAdjacentHTML('beforeend',' '+btn(t('Ещё замер'),'newReading','','tinted sm'));
  toast.hidden=false;
  clearTimeout(toastTimer);
  toastTimer=setTimeout(()=>toast.hidden=true,repeat?8500:3800);
}
function setLoginLanguageOpen(menu, open) {
  menu.querySelector('.login-language-trigger').setAttribute('aria-expanded', String(open));
  menu.querySelector('.login-language-options').hidden = !open;
}
function closeLoginLanguageOutside(event) {
  const menu = document.querySelector('.login-language');
  if (menu && !menu.contains(event.target)) setLoginLanguageOpen(menu, false);
}
// A touch on non-interactive page content may never produce a click in iOS Safari.
document.addEventListener('touchstart', closeLoginLanguageOutside, {capture:true, passive:true});
document.addEventListener('pointerdown', closeLoginLanguageOutside, {capture:true, passive:true});
document.addEventListener('click', event => {
  const menu = document.querySelector('.login-language');
  if (!menu) return;
  const trigger = menu.querySelector('.login-language-trigger');
  if (trigger.contains(event.target)) {
    setLoginLanguageOpen(menu, trigger.getAttribute('aria-expanded') !== 'true');
  } else if (event.target.closest('.login-language-options [aria-current="true"]')) {
    event.preventDefault();
    setLoginLanguageOpen(menu, false);
    trigger.focus({preventScroll:true});
  } else if (!menu.contains(event.target)) {
    setLoginLanguageOpen(menu, false);
  }
});
document.addEventListener('keydown', event => {
  const menu = document.querySelector('.login-language');
  if (event.key === 'Escape' && menu && !menu.querySelector('.login-language-options').hidden) {
    event.preventDefault();
    setLoginLanguageOpen(menu, false);
    menu.querySelector('.login-language-trigger').focus({preventScroll:true});
  }
});
document.addEventListener('click',event=>{
  const trigger=event.target.closest('.mm-picker-trigger');
  if (trigger) {if(!requestBusy)openPicker(trigger);return;}
  const button=event.target.closest('[data-act]');
  if (button&&!requestBusy) actions[button.dataset.act]?.(button.dataset.id||'',button);
});
app.addEventListener('keydown',event=>{
  if (requestBusy||!event.target.matches('.pressure-point')||!['Enter',' '].includes(event.key)) return;
  event.preventDefault();
  actions[event.target.dataset.act]?.(event.target.dataset.id,event.target);
});
app.addEventListener('input',event=>{
  if (event.target.id==='pressure-settings-search') {
    app.querySelector('#pressure-settings-results').innerHTML=settingsRows(event.target.value);
    syncInstallButtons();
    return;
  }
  if (event.target.id!=='pressure-search') return;
  query=event.target.value;
  app.querySelector('#pressure-history').innerHTML=historyGroups();
});
document.addEventListener('input',event=>{if(event.target.matches('.mm-date input'))syncDate(event.target);});
document.addEventListener('change',event=>{
  const field=event.target;
  if (field.name==='postDoseEnabled') field.form.elements.postDoseMinutes.required=field.checked;
  if (field.matches('.mm-date input')) syncDate(field);
  if (field.dataset.filter==='type') filterType=field.value;
  else if (field.dataset.filter==='tag') filterTag=field.value;
  else if (field.dataset.filter==='medicine') {medicine=field.value;selectedDose=null;}
  else if (field.dataset.filter==='usageMedicine') usageMedicine=field.value;
  else if (field.dataset.filter==='dose') selectedDose=field.value;
  else if (field.dataset.filter==='window') windowHours=Number(field.value);
  else return;
  render();
  [...app.querySelectorAll('input[data-filter]')].find(input=>input.dataset.filter===field.dataset.filter)?.closest('.mm-picker').querySelector('button').focus();
});
dialog.addEventListener('close',()=>{if(submitter?.isConnected)submitter.focus({preventScroll:true});});
dialog.addEventListener('click',event=>{
  if (!requestBusy && event.target===dialog) {
    const bounds=dialog.getBoundingClientRect();
    if (event.clientY<bounds.top || event.clientY>bounds.bottom || event.clientX<bounds.left || event.clientX>bounds.right) dialog.close();
  }
});
window.addEventListener('popstate',()=>{
  if(pickerDialog.open)pickerDialog.close();
  if(dialog.open)dialog.close();
  if(tabDestination===undefined)render('POP');
  else {const destination=tabDestination;tabDestination=undefined;writeRoute([destination],{replace:true,motion:'POP'});}
});
document.addEventListener('submit',async event=>{
  const element=event.target, action=element.dataset.form;
  if(!action)return;
  event.preventDefault();
  if(requestBusy)return;
  requestBusy=true;
  const submit=element.querySelector('button[type=submit]'); submit.disabled=true;
  const error=element.querySelector('.mm-error'); error.textContent='';
  try {
    const data={...Object.fromEntries(new FormData(element)),action,id:element.dataset.id||'',version:journal.version};
    const newTextSize=action==='preferences'?data.textSize:undefined;
    delete data.textSize;
    if(action==='save') {
      if(data.timezone!==browserTimezone()) throw Error(t('Часовой пояс устройства изменился. Откройте форму заново.'));
      data.at=data.date+'T'+data.time;
      const previous=data.id?journal.entries[data.id]:null;
      if(previous&&localEntry(previous,data.timezone)===data.at) {
        data.timestamp=previous.timestamp;
      } else {
        const moment=new Date(data.at);
        if(!Number.isFinite(moment.getTime())||localDateTime(moment,data.timezone)!==data.at) {
          throw Error(t('Такого местного времени нет. Проверьте дату и время.'));
        }
        data.timestamp=moment.getTime()/1000;
      }
    }
    if(action==='restore') {
      if(!element.elements.confirmed.checked) throw Error(t('Подтвердите замену журнала.'));
      const file=element.elements.backup.files[0];
      if(!file||file.size>10_000_000) throw Error(t('Выберите JSON-файл до 10 МБ.'));
      try{data.backup=JSON.parse(await file.text());}catch{throw Error(t('Файл содержит некорректный JSON.'));}
    }
    if(action==='enableAccounts'||action==='accountSettings') data.open=element.elements.open.checked;
    if(action==='login'||action==='register') data.remember=element.elements.remember.checked;
    if(action==='rememberDevice') data.enabled=element.elements.enabled.checked;
    if(action==='accountDelete') data.confirmed=element.elements.confirmed.checked;
    if(action==='shareCreate'||action==='shareUpdate') data.canEdit=element.elements.canEdit.checked;
    if(action==='statsPreferences') data.statsCards=new FormData(element).getAll('statsCards');
    if(action==='reminders') {
      for (const slot of Object.keys(reminderLabels)) {
        data[slot]={enabled:element.elements.namedItem(slot+'Enabled').checked,time:data[slot+'Time']};
      }
      data.postDoseReminder={enabled:element.elements.postDoseEnabled.checked,minutes:data.postDoseMinutes?Number(data.postDoseMinutes):null};
      delete data.postDoseEnabled;
      delete data.postDoseMinutes;
    }
    const result=await call('change',data);
    if(newTextSize) setTextSize(newTextSize);
    if(action==='joinShare'||action==='leaveShare') {location.replace(workspaceUrl(result.workspace||''));return;}
    if(['login','register','logout','enableAccounts','accountSettings','changePassword','profileName','accountReset','accountDelete','shareCreate','shareUpdate','shareRevoke','rememberDevice','linkLegacy'].includes(action)) {
      if(dialog.open)dialog.close();
      if(action==='logout') {location.replace(workspaceUrl(''));return;}
      registering=false;
      if (location.hash==='#register') history.replaceState(history.state,'',location.pathname+location.search);
      accept(await call('state'));
      render();
      if(result.token)showInvitation(result.token);
      else if(action==='login'||action==='register'){void restorePushTimezone();reviewInvitation();}
      else if(action==='changePassword'||action==='accountReset')showToast(t('Пароль обновлён'));
      else if(action==='profileName')showToast(t('Имя сохранено'));
      else if(action==='accountDelete')showToast(t('Аккаунт удалён'));
      else if(action==='rememberDevice')showToast(t('Настройка автовхода сохранена'));
      else if(action==='linkLegacy')showToast(t('Старый дневник привязан'));
      return;
    }
    accept(result);
    const logAfter=action==='medicine'&&data.logAfter==='1';
    const planEdit=action==='planSave'||action==='planRemove';
    if(action!=='reminders'&&!logAfter&&!planEdit)dialog.close();
    render();
    if(action==='reminders')reminderSettings();
    if(planEdit)dosePlanSettings();
    if(logAfter)entryForm('dose','',result.savedMedicineId);
    const saved=result.savedFollowUpAt?(t('Замер запланирован ·')+' ')+stamp(localDateTime(new Date(result.savedFollowUpAt*1000))):t('Сохранено');
    showToast(action==='delete'?t('Запись удалена'):action==='restore'?t('Журнал восстановлен'):saved,
      action==='save'&&data.type==='reading'&&!data.id);
  } catch(issue) {error.textContent=issue.message;}
  finally {submit.disabled=false;requestBusy=false;}
});
const editingInput='input, textarea, select, [contenteditable]:not([contenteditable=false])';
let pendingRefresh, renderedDay, renderedZone, reloadingApp=false;
const canRefreshSession=()=>journal?.signedIn&&!dialog.open&&!pickerDialog.open&&!requestBusy&&!reloadingApp&&!document.hidden&&!document.activeElement?.closest(editingInput);
function refreshSession() {
  if(!canRefreshSession())return Promise.resolve(false);
  if(!pendingRefresh)pendingRefresh=(async()=>{
    const previous=journal;
    try{
      const next=await call('state');
      if(previous!==journal||!canRefreshSession())return false;
      if (/^[a-f0-9]{64}$/.test(next.appBuild) && next.appBuild!==loadedBuild) {
        reloadingApp=true;
        showToast(t('Обновляю приложение…'));
        location.reload();
        return 'reloading';
      }
      if(next.version!==journal.version||next.signedIn!==journal.signedIn||next.account?.id!==journal.account?.id
          ||next.account?.name!==journal.account?.name||next.ownerName!==journal.ownerName
          ||next.canEdit!==journal.canEdit||next.registrationOpen!==journal.registrationOpen||next.remembered!==journal.remembered
          ||JSON.stringify(next.shared)!==JSON.stringify(journal.shared)||JSON.stringify(next.shares)!==JSON.stringify(journal.shares)
          ||JSON.stringify(next.administration)!==JSON.stringify(journal.administration)
          ||JSON.stringify(next.dosePlan?.today)!==JSON.stringify(journal.dosePlan?.today)
          ||today()!==renderedDay||browserTimezone()!==renderedZone){accept(next);render();renderedDay=today();renderedZone=browserTimezone();void restorePushTimezone();}
      return true;
    } catch (issue) {
      if(issue.code==='workspace_unavailable')location.replace(workspaceUrl(''));
      return false;
    }
  })().finally(()=>{pendingRefresh=undefined;});
  return pendingRefresh;
}
async function start() {
  void refreshPressureWorkerLanguage();
  try {accept(await call('state'));render();renderedDay=today();renderedZone=browserTimezone();void restorePushTimezone();reviewInvitation();}
  catch(error) {if(error.code==='workspace_unavailable'){location.replace(workspaceUrl(''));return;}app.innerHTML='<article class="page mm-page">'+pageHead(t('Дневник давления'))+'<p class="mm-danger">'+esc(error.message)+'</p></article>';}
}
pickerDialog.addEventListener('click',event=>{
  if (event.target===pickerDialog || event.target.closest('[data-picker-close]')) {
    pickerDialog.close();
    return;
  }
  if (event.target.closest('[data-picker-done]')) {
    applyPicker([...activePicker.values]);
    return;
  }
  const button=event.target.closest('[data-picker-index]');
  if (!button) return;
  const value=activePicker.items[Number(button.dataset.pickerIndex)].id;
  if (!activePicker.multiple) {
    applyPicker([value]);
    return;
  }
  if (activePicker.values.has(value)) activePicker.values.delete(value);
  else activePicker.values.add(value);
  renderPickerRows();
  pickerDialog.querySelector('[data-picker-index="'+button.dataset.pickerIndex+'"]')?.focus({preventScroll:true});
});
pickerDialog.addEventListener('input',event=>{
  if (event.target.matches('[data-picker-search]')) renderPickerRows();
});
pickerDialog.addEventListener('keydown',event=>{
  const options=[...pickerDialog.querySelectorAll('[data-picker-index]')];
  if (!options.length || !['ArrowUp','ArrowDown','Home','End'].includes(event.key)) return;
  if (event.target.matches('[data-picker-search]') && ['Home','End'].includes(event.key)) return;
  event.preventDefault();
  const index=options.indexOf(document.activeElement);
  const position=event.key==='Home'||(index===-1&&event.key==='ArrowDown')?0:event.key==='End'||index===-1?options.length-1
    :(index+(event.key==='ArrowDown'?1:-1)+options.length)%options.length;
  options[position].focus();
});
pickerDialog.addEventListener('close',()=>{
  const trigger=activePicker?.trigger;
  activePicker=undefined;
  if (trigger?.isConnected) trigger.focus({preventScroll:true});
});
function enableSheetSwipe(sheet) {
  let drag, dismissTimer;
  let blockClick=false;
  const noDrag='input[type=range], [role=slider], [data-sort-handle]';
  const mouseEditable='input, textarea, select, [contenteditable]';
  const topTolerance=1;
  const syncScroll=()=>sheet.classList.toggle('mm-sheet-scrolled',sheet.scrollTop>topTolerance);

  function begin(target,point,id,kind) {
    if (dismissTimer) return;
    drag=undefined;
    blockClick=false;
    syncScroll();
    const fromHandle=Boolean(target.closest('.mm-sheet-handle'));
    if (requestBusy || target.closest(noDrag) || (kind==='mouse' && target.closest(mouseEditable))
      || (!fromHandle && scrolledAboveTop(target,sheet,topTolerance))) return;
    const {clientX:x,clientY:y}=point;
    const bounds=sheet.getBoundingClientRect();
    if (x<bounds.left || x>bounds.right || y<bounds.top || y>bounds.bottom) return;
    drag={id,kind,x,y,fromHandle,lastY:y,time:performance.now(),vy:0,delta:0,locked:false};
  }
  function move(event,point) {
    if (requestBusy || (drag.kind==='touch' && !event.cancelable)) return finish(false);
    const dy=point.clientY-drag.y;
    if (!drag.locked) {
      const dx=Math.abs(point.clientX-drag.x);
      if (drag.kind==='touch' && dy>=4 && dy>dx*1.2 && dy<10) {
        if (!drag.fromHandle && scrolledAboveTop(event.target,sheet,topTolerance)) return finish(false);
        // Claim the initial downward movement before the browser starts a scroll.
        event.preventDefault();
        return;
      }
      if (dx<10 && Math.abs(dy)<10) return;
      if (dy<=dx*1.2 || (!drag.fromHandle && scrolledAboveTop(event.target,sheet,topTolerance))) return finish(false);
      drag.locked=true;
      blockClick=true;
      if (drag.kind==='mouse') sheet.setPointerCapture(drag.id);
      sheet.style.transition='none';
    }
    if (event.cancelable) event.preventDefault();
    const now=performance.now();
    if (now>drag.time) drag.vy=(point.clientY-drag.lastY)/(now-drag.time);
    drag.time=now;
    drag.lastY=point.clientY;
    drag.delta=Math.max(0,dy);
    sheet.style.transform=`translateY(${drag.delta}px)`;
  }
  function finish(released) {
    const motion=drag;
    drag=undefined;
    if (!motion?.locked) return;
    const vy=performance.now()-motion.time>80?0:motion.vy;
    const dismiss=released && !requestBusy && dismissesOnRelease({delta:motion.delta,vy,height:sheet.offsetHeight});
    const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
    sheet.style.transition=reduced?'none':'transform .2s';
    sheet.style.transform=dismiss&&!reduced?'translateY(110%)':'';
    if (dismiss) {
      if (reduced) sheet.close();
      else dismissTimer=setTimeout(()=>{
        dismissTimer=undefined;
        if (sheet.open && !requestBusy) sheet.close();
        else sheet.style.removeProperty('transform');
      },180);
    }
  }
  sheet.addEventListener('touchstart',event=>{
    if (event.touches.length!==1) return finish(false);
    const touch=event.touches[0];
    begin(event.target,touch,touch.identifier,'touch');
  },{passive:true});
  sheet.addEventListener('touchmove',event=>{
    if (drag?.kind!=='touch') return;
    const touch=event.touches[0];
    if (event.touches.length!==1 || touch.identifier!==drag.id) return finish(false);
    move(event,touch);
  },{passive:false});
  sheet.addEventListener('touchend',event=>{
    if (drag?.kind!=='touch' || !Array.from(event.changedTouches).some(touch=>touch.identifier===drag.id)) return;
    if (drag.locked && event.cancelable) event.preventDefault();
    finish(true);
  },{passive:false});
  sheet.addEventListener('touchcancel',()=>{if (drag?.kind==='touch') finish(false);});
  sheet.addEventListener('pointerdown',event=>{
    if (event.pointerType==='mouse' && event.button===0) begin(event.target,event,event.pointerId,'mouse');
  });
  sheet.addEventListener('pointermove',event=>{
    if (drag?.kind==='mouse' && drag.id===event.pointerId) {
      if (event.buttons&1) move(event,event);
      else finish(false);
    }
  });
  const endMouse=event=>{
    if (drag?.kind==='mouse' && drag.id===event.pointerId) finish(event.type==='pointerup');
  };
  sheet.addEventListener('pointerup',endMouse);
  sheet.addEventListener('pointercancel',endMouse);
  sheet.addEventListener('lostpointercapture',endMouse);
  sheet.addEventListener('scroll',syncScroll,{passive:true});
  sheet.addEventListener('toggle',syncScroll);
  sheet.addEventListener('click',event=>{
    if (!blockClick || !event.detail) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    blockClick=false;
  },true);
  sheet.addEventListener('cancel',event=>{if (requestBusy) event.preventDefault();});
  sheet.addEventListener('close',()=>{
    drag=undefined;
    clearTimeout(dismissTimer);
    dismissTimer=undefined;
    sheet.classList.remove('mm-sheet-scrolled');
    sheet.style.removeProperty('transform');
    sheet.style.removeProperty('transition');
  });
}
enableSheetSwipe(dialog);
enableSheetSwipe(pickerDialog);
<?php if (is_file(__DIR__.'/money-assets/app-gestures.js')): ?>
let sharedPageGestures;
try {
  sharedPageGestures = await import('./money-assets/app-gestures.js?v=2');
} catch {}
if (sharedPageGestures) {
  sharedPageGestures.bindAppGestures({
    app, nav, pullStatus:document.querySelector('#mm-pull-status'), route,
    canInteract:canRefreshSession, canRefresh:canRefreshSession,
    text:{pull:t('Pull down to refresh'), release:t('Release to refresh'), refreshing:t('Refreshing…')},
    refresh:async () => {
      const refreshed=await refreshSession();
      if (refreshed===true) showToast(t('Data refreshed.'));
      else if (canRefreshSession()) showToast(t('Could not refresh data. Please try again.'));
    },
  });
} else {
<?php endif; ?>
const pullStatus=document.querySelector('#mm-pull-status');
const refreshDistance=76;
let pageSwipe;
let showingRefresh=false;
function resetPageSwipe() {
  pageSwipe=undefined;
  app.classList.remove('mm-tab-swiping');
  app.style.removeProperty('--tab-swipe-offset');
  if (!showingRefresh) pullStatus.hidden=true;
}
function blocksTabSwipe(target) {
  if (target.closest('input, textarea, select, [data-sort-handle], .pressure-point, .mm-chart-bar')) return true;
  for (let element=target; element && element!==app; element=element.parentElement) {
    if (element.scrollWidth>element.clientWidth+1 && /^(auto|scroll)$/.test(getComputedStyle(element).overflowX)) return true;
  }
  return false;
}
async function refreshNow() {
  if (showingRefresh || !canRefreshSession()) return;
  showingRefresh=true;
  pullStatus.textContent=t('Refreshing…');
  pullStatus.hidden=false;
  try {
    const refreshed=await refreshSession();
    if (refreshed===true) showToast(t('Data refreshed.'));
    else if (canRefreshSession()) showToast(t('Could not refresh data. Please try again.'));
  } finally {
    showingRefresh=false;
    pullStatus.hidden=true;
  }
}
app.addEventListener('touchstart', event=>{
  resetPageSwipe();
  if (event.touches.length!==1 || showingRefresh || !canRefreshSession()
      || event.target.closest(editingInput)) return;
  const touch=event.touches[0];
  const tabs=[...nav.querySelectorAll('button[data-act="go"]')];
  const index=tabs.findIndex(button=>button.dataset.id===route());
  const insideEdges=touch.clientX>18 && touch.clientX<window.innerWidth-18;
  const horizontal=index>=0 && insideEdges && !blocksTabSwipe(event.target);
  const vertical=window.scrollY<=1 && !scrolledAboveTop(event.target,app);
  if (horizontal||vertical) {
    pageSwipe={id:touch.identifier,x:touch.clientX,y:touch.clientY,tabs,index,horizontal,vertical,axis:'',distance:0};
  }
},{passive:true});
app.addEventListener('touchmove', event=>{
  const swipe=pageSwipe;
  if (!swipe) return;
  const touch=event.touches[0];
  if (event.touches.length!==1 || touch.identifier!==swipe.id || !canRefreshSession()) return resetPageSwipe();
  const dx=touch.clientX-swipe.x, dy=touch.clientY-swipe.y;
  if (!swipe.axis) {
    if (Math.max(Math.abs(dx),Math.abs(dy))<12) return;
    if (Math.abs(dx)>Math.abs(dy)*1.35) {
      if (!swipe.horizontal || !swipe.tabs[swipe.index+(dx<0?1:-1)]) return resetPageSwipe();
      swipe.axis='x';
    } else if (Math.abs(dy)>Math.abs(dx)*1.35) {
      if (!swipe.vertical || dy<0 || window.scrollY>1) return resetPageSwipe();
      swipe.axis='y';
    } else return;
  }
  if (event.cancelable) event.preventDefault();
  if (swipe.axis==='x') {
    swipe.distance=dx;
    const offset=Math.min(34,Math.abs(dx)*.24)*Math.sign(dx);
    app.style.setProperty('--tab-swipe-offset',offset+'px');
    app.classList.add('mm-tab-swiping');
  } else {
    swipe.distance=dy;
    pullStatus.textContent=dy>=refreshDistance?t('Release to refresh'):t('Pull down to refresh');
    pullStatus.hidden=dy<12;
  }
},{passive:false});
app.addEventListener('touchend', event=>{
  const swipe=pageSwipe;
  if (!swipe || !Array.from(event.changedTouches).some(touch=>touch.identifier===swipe.id)) return;
  resetPageSwipe();
  if (!canRefreshSession()) return;
  if (swipe.axis==='x' && Math.abs(swipe.distance)>=Math.min(96,Math.max(64,window.innerWidth*.2))) {
    const current=swipe.tabs[swipe.index];
    const destination=swipe.tabs[swipe.index+(swipe.distance<0?1:-1)];
    if (current.isConnected && current.dataset.id===route()) destination?.click();
  } else if (swipe.axis==='y' && swipe.distance>=refreshDistance && window.scrollY<=1) void refreshNow();
},{passive:true});
app.addEventListener('touchcancel',resetPageSwipe,{passive:true});
<?php if (is_file(__DIR__.'/money-assets/app-gestures.js')): ?>
}
<?php endif; ?>
document.addEventListener('visibilitychange',refreshSession);
window.addEventListener('pageshow',event=>{if(event.persisted)void refreshSession();});
document.addEventListener('visibilitychange',updateReminder);
window.addEventListener('storage',event=>{if(event.key===reminderKey)updateReminder();});
setInterval(updateReminder,15000);
setInterval(refreshSession,60000);
start();

</script>
</body>
</html>
